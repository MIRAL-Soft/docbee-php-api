<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\DTO\AgreementDTO;
use miralsoft\docbee\api\Query\QueryBuilder;
use miralsoft\docbee\api\Resource\Concerns\NotSearchable;

/**
 * Provides access to Docbee Agreement records.
 *
 * @extends AbstractResource<AgreementDTO>
 */
final class AgreementResource extends AbstractResource
{
    use NotSearchable;

    protected string $endpoint = 'agreement';
    protected string $dtoClass = AgreementDTO::class;
    protected string $listKey  = 'agreement';

    // Requested by default: without `fields` Docbee returns little more than id and name
    // (seen on every resource checked live on 2026-12-18). Unknown names are ignored.
    private const array ALL_FIELDS = [
        'id', 'link', 'modified', 'components', 'finished', 'invoices', 'periods', 'type',
        'agreementCategory', 'autoRenew', 'customer', 'customerLocation', 'customerObjects', 'description',
        'infoFiles', 'invoiceCycle', 'name', 'noticePeriod', 'number', 'price', 'renewCycle', 'threshold',
        'ticketSla', 'timeEstimate', 'withInvoice', 'withinWorkingSla', 'erpCompany',
        'allServiceTypesInclusive', 'internalDescription', 'contentItems',
    ];

    protected array $findFields        = self::ALL_FIELDS;
    protected array $defaultListFields = self::ALL_FIELDS;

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
