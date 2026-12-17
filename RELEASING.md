# Releasing

How a new version of `miralsoft/docbee-api` gets from `main` to the people who install it. Follow
it step by step; the steps that get forgotten are the ones at the end.

## Versioning

Semantic versioning. The git tag `vX.Y.Z` is the only place the version is stated; `composer.json`
carries no version field, and Packagist reads the version from the tag.

- **Major:** a change to the public API that can break a consumer (a removed or renamed method, a
  changed signature or return type, a changed exception type, a behaviour change a consumer has to
  react to).
- **Minor:** new functionality that keeps existing code working.
- **Patch:** bug fixes only.

## Channel

- **Packagist:** <https://packagist.org/packages/miralsoft/docbee-api>, linked to this GitHub
  repository. A GitHub webhook tells Packagist about every push, so a new tag normally appears
  within a minute or two. If it has not appeared after ten minutes, a maintainer of the package can
  press **Update** on the Packagist page.
- **Install address**, as Packagist documents it: `composer require miralsoft/docbee-api`.

## Steps

1. **Changelog.** In a pull request to `main`, rename `## [Unreleased]` in `CHANGELOG.md` to
   `## [X.Y.Z] - YYYY-MM-DD` and add a new, empty `## [Unreleased]` above it. The pull request is a
   normal one, not a draft, so the required checks run.
2. **Merge** the pull request once every required check is green ("Rebase and merge").
3. **Tag** the merged commit on `main`, after the merge and not before:

   ```bash
   git switch main && git pull --ff-only
   git tag -a vX.Y.Z -m "Release X.Y.Z"
   git push origin vX.Y.Z
   ```

   Before pushing the tag, check that `CHANGELOG.md` on that commit has the section
   `## [X.Y.Z]`: a tag is published to Packagist the moment it is pushed, and nothing can stop it
   afterwards.
4. **Release notes.** Create a GitHub release for the tag. The notes are written for the people
   who use the library, not copied from the changelog: what is new, what changed and what a user
   has to do, measured against the previous release. A fix is listed only if the problem existed
   in a version that was released before.
5. **Check the result** instead of trusting the green run:
   - `https://repo.packagist.org/p2/miralsoft/docbee-api.json` is JSON and lists the new version;
   - in an empty folder, `composer require miralsoft/docbee-api:^X.Y` installs the new version, and
     `vendor/miralsoft/docbee-api/` holds `src/`, `composer.json`, `README.md`, `CHANGELOG.md`,
     `LICENSE` and `SECURITY.md`, without `tests/`, `bin/` or CI files (`.gitattributes`).
6. **Supported versions:** when a new major version is released, update the table in
   `SECURITY.md`.

## Withdrawing a release

A published tag is never moved or deleted. A broken release is followed by a fixed one, and the
changelog marks the broken version as withdrawn.
