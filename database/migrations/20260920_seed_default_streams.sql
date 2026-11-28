-- Idempotent stream master seed.
-- Common is intentionally not a stream row: student_session.StreamId = 0 means common/not applicable.
-- Existing names are matched case-insensitively after trimming and are never updated.

INSERT INTO `streams` (`stream`, `is_active`, `created_at`, `updated_at`)
SELECT seed.stream_name, 'yes', CURRENT_TIMESTAMP, NULL
FROM (
    SELECT 'BIO' AS stream_name
    UNION ALL SELECT 'Math'
    UNION ALL SELECT 'Commerce'
    UNION ALL SELECT 'Arts'
) seed
WHERE NOT EXISTS (
    SELECT 1
    FROM `streams` existing_stream
    WHERE LOWER(TRIM(COALESCE(existing_stream.`stream`, ''))) = LOWER(seed.stream_name)
);
