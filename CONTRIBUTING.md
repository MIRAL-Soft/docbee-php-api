# Contributing

Thank you for helping. These rules apply to every contribution, whether written by hand or with
the help of a tool.

## Setup

Requirements: PHP 8.3 or newer and Composer 2.

```bash
composer install
```

`composer.lock` is committed so that development and CI use the same tool versions. Consumers of
the library are not affected by it; Composer resolves their dependencies from `composer.json`.

## Checks

Run all checks with one command before you open a pull request:

```bash
composer check
```

It runs, in this order:

| Step | Command | What it checks |
|---|---|---|
| Composer | `composer validate --strict` | `composer.json` and the lock file agree |
| Coding standard | `composer cs` | PSR-12, configured in `phpcs.xml.dist`; `composer cs:fix` repairs most findings |
| Static analysis | `composer analyse` | PHPStan level 8 without a baseline |
| Unit tests | `composer test` | the offline unit suite |
| Dependencies | `composer audit` | no known security advisories in the locked dependencies |

CI runs the same checks on PHP 8.3, 8.4 and 8.5, once against the lock file and once with the newest and
the lowest dependency versions the constraints allow.

## Tests

- **Unit tests** (`tests/Unit`) run offline against a mocked HTTP client. Every bug fix comes with a
  test that fails without the fix. Every new method comes with tests.
- **Integration tests** (`tests/Integration`, `composer test:integration`) call a real Docbee tenant
  and only read. They are opt-in: copy `tests/.env.test.example` to `tests/.env.test` and fill in
  your own tenant and token. Without credentials they are skipped. Never commit `tests/.env.test`.
- **Write tests** (`tests/IntegrationWrite`, `composer test:integration-write`) create and delete
  data. They run only when `DOCBEE_ALLOW_WRITES=1` and a dedicated test customer and ticket are
  configured, check before writing that the ticket belongs to that customer, and delete only what
  they created. Run them only against data that exists for testing.

Test data in committed files is made up. Real names, addresses, phone numbers, tenants and tokens
never go into code, tests, fixtures or logs.

## Coding rules

- PHP 8.3 language level, `declare(strict_types=1);` in every file, PSR-4 autoloading under
  `miralsoft\docbee\api\`.
- PSR-12 coding standard, PHPStan level 8 without a baseline.
- Public methods carry a docblock with parameter shapes and the exceptions they throw.
- Behaviour of the Docbee API that the library relies on and that the specification does not
  state is checked against a real tenant and documented where it is relied on, with the date it
  was checked.
- Nothing that could identify a person or a secret is logged or put into an exception message;
  request URLs are redacted (`Util\UrlRedactor`).
- Everything in the repository is written in English.

## Commits and pull requests

- One logical change per commit, with a message in the imperative mood and a type prefix:
  `feat:`, `fix:`, `docs:`, `test:`, `build:`, `ci:`, `chore:`, `style:`, `refactor:`.
- A pull request targets `main`, or the release branch `release/X.Y.Z` while one is open (see
  `RELEASING.md`), passes all checks, and adds an entry under `## [Unreleased]` in
  `CHANGELOG.md` when users of the library can notice the change.
- Pull requests are merged with "Rebase and merge".
- A change that breaks the public API is released as a new major version; say so in the pull
  request.

## What this project does not accept

- Secrets, credentials or real customer data in any file, test or commit.
- Code that sends data anywhere other than the configured Docbee tenant.
- New runtime dependencies without a discussion in an issue first.

## Security

Report vulnerabilities as described in `SECURITY.md`, not in a public issue.

## Licence

By contributing you agree that your contribution is licensed under the MIT licence of this
project (`LICENSE`).
