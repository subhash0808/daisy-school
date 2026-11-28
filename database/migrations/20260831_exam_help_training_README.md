# Exam Help & Training (Hinglish)

17 numbered guides (00-16) for the current CodeIgniter exam workflow. These use
the existing `Examination` category, `Helpcenter` screens, search, contextual
question-mark button, role checks and staff completion tracking.

## Scope

- Reuses category slug `examination` and the existing start article
  `exam-result-workflow` without changing its ID.
- Adds/updates the other 16 stable exam guide slugs in the content seed.
- Updates only `help_categories` and `help_articles`. No academic records,
  role permissions, table definitions or `help_user_progress` rows are changed.
- Re-running updates the same guides; it does not create duplicate articles.
- Existing article IDs, video fields and author fields are preserved on updates.
  Custom edits to these 17 supplied guides are replaced. Other guides/categories
  are not changed. Review/export school-specific edits before upgrading.
- Content is school-independent. No credentials, school IDs, real student data,
  hostname or academic-session ID are included.

## What Staff Should Open

`Help & Training > Examination > 00. Exam Training: Yahan Se Shuru Karein`

Project-relative route: `helpcenter/article/exam-result-workflow`

Guides cover session/subject mapping, Exam Group, Add Subjects, CCE, school
header/templates, partial marks/grades, generation/skipped students, A4 Portrait
marksheets, A3 Landscape Patrak, summary, old/new result-screen differences,
schedule/admit cards, corrections/new session, troubleshooting and daily checks.
Each guide has previous/next links. The start article has the full guide index.

## Recommended Server Deployment: Terminal

Prerequisite: the existing Help & Training module/tables and exam workflow are
already installed. This package is help content, not an exam schema upgrade.

1. Upload these files into the corresponding folders of each school project:
   - `database/seeds/exam_help_hinglish.php`
   - `tools/install_exam_help.php`
2. Open a terminal **inside that school's project root**. The installer uses
   the existing `application/config/database.php`, its `database_local.php`
   and any existing `SCHOOL_DB_*` environment overrides. Do not copy another
   school's connection file or put passwords in commands.
3. Run the read-only check and confirm the displayed database name:

   ```bash
   php tools/install_exam_help.php --dry-run
   ```

4. Create a private backup directory outside `public_html`/all web roots:

   ```bash
   mkdir -p "$HOME/exam_help_backups"
   ```

5. Install the help content:

   ```bash
   php tools/install_exam_help.php --apply --backup-dir="$HOME/exam_help_backups"
   ```

   The command backs up affected help rows before a transactional upsert. It
   exits on failed prerequisites or SQL errors. No records change in dry-run.
   Review the exit/result before moving to another school.
6. Each school has its own DB: repeat steps 2-5 per school project. Copying PHP
   files through the common file-deployment folder alone does **not** install
   DB-backed articles. Do not run an unreviewed bulk DB command.
7. Log in normally. Open the Examination category, guide 00, a marks-entry
   screen's question-mark help button and an A3 search. Check normal teacher
   access using the existing `help_center` permission. Content editing still
   uses `help_content_management`; this package grants no permissions.

## Alternative: phpMyAdmin SQL Import

Use either the terminal installation above or this alternative; both target
the same article slugs.

1. Select the correct school database. Back up `help_categories`,
   `help_articles` and `help_user_progress` before import.
2. Confirm existing help tables are InnoDB with a single-column unique `slug`
   index on categories/articles, and the Examination category is active.
3. Import `20260831_exam_help_training_hinglish.sql`. Do not import into a
   different school's DB. Review the import result for errors.
4. Reload Help & Training and run the screen checks above.

The SQL uses hex-encoded UTF-8 content literals to preserve HTML, apostrophes
and backslashes across server SQL modes. The readable source of truth is
`database/seeds/exam_help_hinglish.php`.

## Maintenance and Verification

Content can be edited through the existing Manage Content page. For a shared
deployment update, edit the seed and regenerate the SQL:

```bash
php tools/install_exam_help.php --export-sql=database/migrations/20260831_exam_help_training_hinglish.sql
php tools/test_exam_help.php
```

The regression test uses strictly checked connection-local temporary help
tables, the real Helpcenter model, and synthetic records. It checks content,
HTML links, idempotent imports, stable article IDs, unrelated content,
roles/search, 14 contextual routes and completion toggling. Never turn off its
temporary-table checks. Tests require a local/test DB account that can create
temporary tables; do not run test fixtures on production.

For recovery, ask the DB administrator to restore only affected help rows from
the backup, keeping article IDs. Do not restore an entire school database just
to undo a help-content update. A JSON backup from the installer contains the
prior affected category/articles and target slugs, not a full database backup.

## Important Training Caveats

- Partial marks saving is supported, but an entered practical subject needs
  both Theory and Practical values. Blank, zero and ABS have distinct meanings.
- Successful regeneration replaces calculated results only for the selected
  Session + Exam Group + Class + Section, and skips incomplete students.
- Interim marksheets can show entered exams before final generation. Patrak
  and final summary require generated results.
- Current CCE final policy is not automatically changed by the legacy Marks
  Grade/Exam Result Rules screens. The guide explicitly documents this limit;
  do not claim automatic compliance with every board's policies.
- Authentication-protected live browser checks require a normal staff login.
