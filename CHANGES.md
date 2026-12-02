moodle-tool_langpackdropper
===========================

Changes
-------

### Unreleased

* 2026-12-02 - Tests: Let the Behat scenario for subdirectory structured language packs really use the subdirectory structured fixture.
* 2026-12-02 - Bugfix: Language packs were not installed or updated, although the tasks reported a success, if the temporary request directory and the language directory of the Moodle instance are located on different filesystems.
* 2026-12-02 - Cleanup: Do not mention the Classic theme in README.md anymore as it was removed from Moodle core in Moodle 5.3.
* 2026-12-02 - Cleanup: Adopt the new Moodle Marketplace URL in README.md
* 2026-12-02 - Prepare compatibility for Moodle 5.3.

### v5.1-r1

* 2025-10-26 - Prepare compatibility for Moodle 5.1.

### v5.0-r2

* 2025-10-26 - Make codechecker happy again
* 2025-10-26 - Tests: Switch Github actions workflows to reusable workflows by Moodle an Hochschulen e.V.

### v5.0-r1

* 2025-04-14 - Prepare compatibility for Moodle 5.0.

### v4.5-r1

* 2025-03-23 - Development: Rename master branch to main, please update your clones.
* 2025-03-23 - Upgrade: Adopt changes from MDL-81960 and MDL-82183 and use new classes.
* 2025-03-23 - Prepare compatibility for Moodle 4.5.

### v4.4-r1

* 2025-03-22 - Improvement: Show the "The language pack URLs were updated." notification only if needed, resolves #2.
* 2025-03-22 - Prepare compatibility for Moodle 4.4.

### v4.3-r1

* 2025-03-21 - Prepare compatibility for Moodle 4.3.

### v4.1-r1

* 2025-03-20 - Upgrade: Fix Behat tests which broke on 4.1.
* 2025-03-20 - Tests: Fix the language pack update Behat Scenario, resolves #1.
* 2025-03-20 - Make codechecker happy again.
* 2025-03-20 - Upgrade: Make the scheduled task non-blocking as this has been deprecated in Moodle core.
* 2025-03-20 - Add sections about capabilities and scheduled task to README.md
* 2025-03-20 - Add UPGRADE.md
* 2025-03-20 - Add automated release to moodle.org/plugins
* 2025-03-20 - Updated Moodle Plugin CI to latest upstream recommendations
* 2025-03-20 - Prepare compatibility for Moodle 4.1.

### v3.11-r3

* 2022-05-03 - Improvement: Add note that language packs will not be removed again

### v3.11-r2

* 2022-03-23 - Improve plugin and admin setting descriptions - Thanks to Ralf Krause!

### v3.11-r1

* 2022-02-27 - Prepare compatibility for Moodle 3.11.

### v3.10-r1

* 2022-02-26 - Prepare compatibility for Moodle 3.10.

### v3.9-r2

* 2022-02-26 - Raise minimum Moodle Core version to cover MDL-73588 - Thanks to David Mudrák!
* 2022-02-26 - Small langugae pack pack fix.

### v3.9-r1

* 2022-01-29 - Initial version.
