-- Keep native student identity columns and the existing student custom fields aligned.
-- Additive and rerunnable. Non-empty custom-field values win; native values only
-- backfill a custom field when that custom value is blank or missing.

START TRANSACTION;

SET @pen_custom_field_id := (
    SELECT id
    FROM custom_fields
    WHERE belong_to = 'students'
      AND LOWER(REPLACE(REPLACE(REPLACE(name, ' ', ''), '_', ''), '-', '')) IN ('pen', 'penno', 'pennumber')
    ORDER BY id
    LIMIT 1
);

SET @apaar_custom_field_id := (
    SELECT id
    FROM custom_fields
    WHERE belong_to = 'students'
      AND LOWER(REPLACE(REPLACE(REPLACE(name, ' ', ''), '_', ''), '-', '')) IN ('apaar', 'apaarid', 'apar', 'aparid')
    ORDER BY id
    LIMIT 1
);

UPDATE students s
INNER JOIN (
    SELECT cv.belong_table_id, cv.field_value
    FROM custom_field_values cv
    INNER JOIN (
        SELECT belong_table_id, MAX(id) AS latest_id
        FROM custom_field_values
        WHERE custom_field_id = @pen_custom_field_id
        GROUP BY belong_table_id
    ) latest ON latest.latest_id = cv.id
) pen ON pen.belong_table_id = s.id
SET s.pen_no = TRIM(pen.field_value)
WHERE @pen_custom_field_id IS NOT NULL
  AND TRIM(COALESCE(pen.field_value, '')) <> '';

UPDATE students s
INNER JOIN (
    SELECT cv.belong_table_id, cv.field_value
    FROM custom_field_values cv
    INNER JOIN (
        SELECT belong_table_id, MAX(id) AS latest_id
        FROM custom_field_values
        WHERE custom_field_id = @apaar_custom_field_id
        GROUP BY belong_table_id
    ) latest ON latest.latest_id = cv.id
) apaar ON apaar.belong_table_id = s.id
SET s.apaar_id = TRIM(apaar.field_value)
WHERE @apaar_custom_field_id IS NOT NULL
  AND TRIM(COALESCE(apaar.field_value, '')) <> '';

UPDATE custom_field_values cv
INNER JOIN students s ON s.id = cv.belong_table_id
SET cv.field_value = TRIM(s.pen_no), cv.updated_at = CURRENT_DATE
WHERE cv.custom_field_id = @pen_custom_field_id
  AND TRIM(COALESCE(cv.field_value, '')) = ''
  AND TRIM(COALESCE(s.pen_no, '')) <> '';

INSERT INTO custom_field_values (belong_table_id, custom_field_id, field_value, updated_at)
SELECT s.id, @pen_custom_field_id, TRIM(s.pen_no), CURRENT_DATE
FROM students s
LEFT JOIN custom_field_values cv
    ON cv.belong_table_id = s.id
   AND cv.custom_field_id = @pen_custom_field_id
WHERE @pen_custom_field_id IS NOT NULL
  AND cv.id IS NULL
  AND TRIM(COALESCE(s.pen_no, '')) <> '';

UPDATE custom_field_values cv
INNER JOIN students s ON s.id = cv.belong_table_id
SET cv.field_value = TRIM(s.apaar_id), cv.updated_at = CURRENT_DATE
WHERE cv.custom_field_id = @apaar_custom_field_id
  AND TRIM(COALESCE(cv.field_value, '')) = ''
  AND TRIM(COALESCE(s.apaar_id, '')) <> '';

INSERT INTO custom_field_values (belong_table_id, custom_field_id, field_value, updated_at)
SELECT s.id, @apaar_custom_field_id, TRIM(s.apaar_id), CURRENT_DATE
FROM students s
LEFT JOIN custom_field_values cv
    ON cv.belong_table_id = s.id
   AND cv.custom_field_id = @apaar_custom_field_id
WHERE @apaar_custom_field_id IS NOT NULL
  AND cv.id IS NULL
  AND TRIM(COALESCE(s.apaar_id, '')) <> '';

-- Run the canonical pass once more so values backfilled above also normalize
-- whitespace in the native columns during this same migration execution.
UPDATE students s
INNER JOIN (
    SELECT cv.belong_table_id, cv.field_value
    FROM custom_field_values cv
    INNER JOIN (
        SELECT belong_table_id, MAX(id) AS latest_id
        FROM custom_field_values
        WHERE custom_field_id = @pen_custom_field_id
        GROUP BY belong_table_id
    ) latest ON latest.latest_id = cv.id
) pen ON pen.belong_table_id = s.id
SET s.pen_no = TRIM(pen.field_value)
WHERE @pen_custom_field_id IS NOT NULL
  AND TRIM(COALESCE(pen.field_value, '')) <> '';

UPDATE students s
INNER JOIN (
    SELECT cv.belong_table_id, cv.field_value
    FROM custom_field_values cv
    INNER JOIN (
        SELECT belong_table_id, MAX(id) AS latest_id
        FROM custom_field_values
        WHERE custom_field_id = @apaar_custom_field_id
        GROUP BY belong_table_id
    ) latest ON latest.latest_id = cv.id
) apaar ON apaar.belong_table_id = s.id
SET s.apaar_id = TRIM(apaar.field_value)
WHERE @apaar_custom_field_id IS NOT NULL
  AND TRIM(COALESCE(apaar.field_value, '')) <> '';

COMMIT;
