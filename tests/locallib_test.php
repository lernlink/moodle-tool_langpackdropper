<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace tool_langpackdropper;

/**
 * Admin tool "Language pack dropper" - Local library tests
 *
 * @package    tool_langpackdropper
 * @copyright  2026 lern.link GmbH <team@lernlink.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversFunction('tool_langpackdropper_copy_directory')]
final class locallib_test extends \advanced_testcase {
    /**
     * Require the local library of the plugin.
     */
    public static function setUpBeforeClass(): void {
        global $CFG;
        require_once($CFG->dirroot . '/admin/tool/langpackdropper/locallib.php');
        parent::setUpBeforeClass();
    }

    /**
     * Test that a directory is copied completely, including its subdirectories, and that the source is left untouched.
     */
    public function test_copy_directory(): void {
        $this->resetAfterTest(true);

        // Build a language pack like directory structure.
        $source = make_request_directory() . '/source';
        mkdir($source . '/subdir/subsubdir', 0777, true);
        file_put_contents($source . '/langconfig.php', "<?php\n\$string['thislanguage'] = 'Deutsch (droppertest)';\n");
        file_put_contents($source . '/moodle.php', "<?php\n\$string['participants'] = 'Mitglieder';\n");
        file_put_contents($source . '/subdir/first.php', 'first');
        file_put_contents($source . '/subdir/subsubdir/second.php', 'second');

        // Copy the directory to a location which does not exist yet.
        $target = make_request_directory() . '/target';
        $this->assertTrue(tool_langpackdropper_copy_directory($source, $target));

        // The target must contain the same files with the same content.
        $this->assertFileEquals($source . '/langconfig.php', $target . '/langconfig.php');
        $this->assertFileEquals($source . '/moodle.php', $target . '/moodle.php');
        $this->assertFileEquals($source . '/subdir/first.php', $target . '/subdir/first.php');
        $this->assertFileEquals($source . '/subdir/subsubdir/second.php', $target . '/subdir/subsubdir/second.php');

        // The source must still be there.
        $this->assertFileExists($source . '/subdir/subsubdir/second.php');
    }

    /**
     * Test that a directory is not copied over an existing target.
     */
    public function test_copy_directory_existing_target(): void {
        $this->resetAfterTest(true);

        // Build a source and a target directory which both exist.
        $source = make_request_directory() . '/source';
        mkdir($source);
        file_put_contents($source . '/langconfig.php', 'new');
        $target = make_request_directory() . '/target';
        mkdir($target);
        file_put_contents($target . '/langconfig.php', 'old');

        // The copy must be refused and the existing target must be left untouched.
        $this->assertFalse(tool_langpackdropper_copy_directory($source, $target));
        $this->assertStringEqualsFile($target . '/langconfig.php', 'old');
    }

    /**
     * Test that nothing is created if the source is not a directory.
     */
    public function test_copy_directory_missing_source(): void {
        $this->resetAfterTest(true);

        // Compose a source which does not exist and a source which is a file.
        $basedir = make_request_directory();
        $sourcefile = $basedir . '/file.php';
        file_put_contents($sourcefile, 'file');

        // The copy must be refused and no target must be created.
        $this->assertFalse(tool_langpackdropper_copy_directory($basedir . '/missing', $basedir . '/target1'));
        $this->assertFileDoesNotExist($basedir . '/target1');
        $this->assertFalse(tool_langpackdropper_copy_directory($sourcefile, $basedir . '/target2'));
        $this->assertFileDoesNotExist($basedir . '/target2');
    }
}
