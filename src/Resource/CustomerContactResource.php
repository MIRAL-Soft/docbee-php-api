<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\CustomerContactDTO;
use miralsoft\docbee\api\Exception\NotFoundException;
use miralsoft\docbee\api\Exception\TooManyCandidatesException;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Util\PhoneNumberNormalizer;

/**
 * Provides access to Docbee customer contact records.
 *
 * ```php
 * $contacts = $client->customerContacts()->findByCustomer(42);
 * ```
 *
 * @extends AbstractResource<CustomerContactDTO>
 *
 * @note The Docbee API accepts `customer=<id>` (plain parameter) for this endpoint,
 *       NOT the standard `customer-eq=<id>` operator form.  Using filterEq('customer', ...)
 *       via QueryBuilder silently returns all records.  Use findByCustomer() or
 *       QueryBuilder::param('customer', $id) instead.
 * @note The Docbee API interprets `id-eq` as a foreign-key (customer ID) filter
 *       for this resource, not as a primary-key filter. To fetch a single record
 *       by its own ID, use find(int $id) instead of list(filterEq('id', ...)).
 */
final class CustomerContactResource extends AbstractResource
{
    protected string $endpoint = 'customerContact';
    protected string $dtoClass = CustomerContactDTO::class;
    protected string $listKey  = 'customerContact';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'customer', 'customerLocation', 'temporary', 'customFields', 'email',
        'firstName', 'gender', 'info', 'labeling', 'lastName', 'mobile', 'name', 'sendEmail',
        'sendEmailIfSelected', 'sendFax', 'sendFaxIfSelected', 'syncToApp', 'telefax', 'telephone',
        'website',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

    /** Fewest digits {@see findByPhone()} accepts; shorter input is not a phone number. */
    public const int PHONE_MIN_DIGITS = 6;

    /** Most search candidates {@see findByPhone()} inspects before it refuses to answer. */
    public const int PHONE_MAX_CANDIDATES = 200;

    /** Page size for the candidate search; 50 is the API maximum for this endpoint. */
    private const int PHONE_PAGE_SIZE = 50;

    /**
     * Returns all contacts belonging to a customer.
     *
     * Uses the plain `customer=<id>` query parameter required by this endpoint
     * (the standard `customer-eq=<id>` operator form is silently ignored by the API).
     *
     * @return list<CustomerContactDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByCustomer(int $customerId): array
    {
        return $this->listAll(QueryBuilder::new()->param('customer', $customerId));
    }

    /**
     * Returns all contacts belonging to a specific customer location.
     *
     * Uses the plain `customerLocation=<id>` query parameter required by this endpoint.
     *
     * @return list<CustomerContactDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByCustomerLocation(int $customerLocationId): array
    {
        return $this->listAll(QueryBuilder::new()->param('customerLocation', $customerLocationId));
    }

    /**
     * Finds a contact by email address.
     *
     * @return list<CustomerContactDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByEmail(string $email): array
    {
        return $this->list(QueryBuilder::new()->filterEq('email', $email));
    }

    /**
     * Finds the contacts whose mobile, telephone or fax number is exactly the given number.
     *
     * Every argument form of the same number gives the same result: `+49 751 123456`,
     * `0049 751 123456`, `0751/123456` and `49751123456` (see {@see PhoneNumberNormalizer}).
     * Several contacts can match, for example when they share a switchboard number, and
     * all of them are returned.
     *
     * How it works: a server-side full-text `search` with the number in international
     * digits, then an exact client-side comparison. The search alone is not enough, it is
     * a full-text search and can hit other fields. Live-verified on 2026-11-05: searching
     * the international digits finds contacts stored as `0751...` as well as `+49751...`;
     * searching the number without country code and trunk zero finds nothing. Stored
     * values with separators (`0751 / 123 456`) did not occur on the tenant checked, so
     * whether the server search finds them is unverified; the client-side comparison
     * itself handles every format.
     *
     * When the number starts with the default country code, a second search runs with the
     * trunk zero kept (`490751...`). Live-verified on 2026-11-06: the server compares digits
     * only, so a contact stored as `+49 (0) 751 ...` is found only by that form. A contact
     * found by both searches is returned once. The candidate limit applies to each search.
     *
     * Returned DTOs carry only `id`, `customer`, `customerLocation`, `name`, `mobile`,
     * `telephone` and `telefax`; use {@see find()} for the full record.
     *
     * @param string $phone              The number to look for, in any common notation.
     * @param string $defaultCountryCode Country code for national numbers (leading single 0),
     *                                   digits only. Applies to the argument and to stored values.
     * @return list<CustomerContactDTO>
     * @throws \InvalidArgumentException when the number has fewer than
     *         {@see PHONE_MIN_DIGITS} digits or the country code is malformed.
     * @throws TooManyCandidatesException when the search yields more than
     *         {@see PHONE_MAX_CANDIDATES} candidates. No partial result is returned,
     *         because it would be indistinguishable from a complete one.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByPhone(string $phone, string $defaultCountryCode = '49'): array
    {
        $needle = PhoneNumberNormalizer::normalize($phone, $defaultCountryCode);

        if (strlen($needle) < self::PHONE_MIN_DIGITS) {
            throw new \InvalidArgumentException(
                'CustomerContactResource::findByPhone(): the phone number needs at least '
                . self::PHONE_MIN_DIGITS . ' digits.'
            );
        }

        // The server search compares digits only, so a number stored as "+49 (0) 751 ..." is
        // indexed as "490751..." and not found by "49751...". A second search covers that form.
        $searchNeedles = [$needle];
        $nationalPart  = substr($needle, strlen($defaultCountryCode));
        if (str_starts_with($needle, $defaultCountryCode) && $nationalPart !== '' && !str_starts_with($nationalPart, '0')) {
            $searchNeedles[] = $defaultCountryCode . '0' . $nationalPart;
        }

        /** @var array<int, CustomerContactDTO> $matches keyed by contact ID, so a contact found twice counts once */
        $matches = [];

        foreach ($searchNeedles as $searchNeedle) {
            $query = QueryBuilder::new()
                ->search($searchNeedle)
                ->fields(['id', 'customer', 'customerLocation', 'name', 'mobile', 'telephone', 'telefax'])
                ->pageSize(self::PHONE_PAGE_SIZE);

            $candidates = 0;

            foreach ($this->cursor($query) as $contact) {
                if (++$candidates > self::PHONE_MAX_CANDIDATES) {
                    throw new TooManyCandidatesException(
                        message:        'CustomerContactResource::findByPhone(): the search returned more than '
                                        . self::PHONE_MAX_CANDIDATES . ' candidates; the result would be incomplete.',
                        candidateLimit: self::PHONE_MAX_CANDIDATES,
                        requestUrl:     $this->endpoint . '?search=' . rawurlencode($searchNeedle),
                    );
                }

                $id = $contact->getId();
                if ($id === null || isset($matches[$id])) {
                    continue;
                }

                foreach ([$contact->getMobile(), $contact->getTelephone(), $contact->getTelefax()] as $stored) {
                    if ($stored !== null && PhoneNumberNormalizer::normalize($stored, $defaultCountryCode) === $needle) {
                        $matches[$id] = $contact;
                        break;
                    }
                }
            }
        }

        return array_values($matches);
    }

    /**
     * Finds contacts whose name contains the given string (case-insensitive).
     *
     * @return list<CustomerContactDTO>
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function findByName(string $name): array
    {
        return $this->list(QueryBuilder::new()->filterIlike('name', "%{$name}%"));
    }

    /** @return array<string, mixed> */
    public function getCustomFields(): array
    {
        return $this->http->get("{$this->endpoint}/customFields");
    }
    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function updateCustomFields(array $data): array
    {
        return $this->http->put("{$this->endpoint}/customFields", $data);
    }
    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function guess(array $data): array
    {
        return $this->http->post("{$this->endpoint}/guess", $data);
    }
    /** @param array<string, mixed> $data */
    public function move(int $id, array $data): CustomerContactDTO
    {
        return CustomerContactDTO::fromArray($this->http->put("{$this->endpoint}/{$id}/move", $data));
    }
    public function export(int $exportProfileId): string
    {
        return $this->http->getRaw("{$this->endpoint}/export/{$exportProfileId}");
    }
    /** @param int[] $ids */
    public function exportByIds(int $exportProfileId, array $ids): string
    {
        return $this->postExportByIds("{$this->endpoint}/exportByIds/{$exportProfileId}", $ids);
    }
}
