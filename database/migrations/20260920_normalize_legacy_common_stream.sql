-- Normalize the legacy "Common" stream sentinel to StreamId 0.
-- Real streams and their mappings are not changed. Safe to rerun.

UPDATE `student_session` ss
INNER JOIN `streams` st ON st.id = ss.StreamId
SET ss.StreamId = 0
WHERE LOWER(TRIM(COALESCE(st.stream, ''))) = 'common';

UPDATE `exam_group_class_batch_exam_students` roster
INNER JOIN `streams` st ON st.id = roster.stream_id
SET roster.stream_id = 0
WHERE LOWER(TRIM(COALESCE(st.stream, ''))) = 'common';

DELETE subject_map
FROM `exam_subject_group_streams` subject_map
INNER JOIN `streams` st ON st.id = subject_map.stream_id
WHERE LOWER(TRIM(COALESCE(st.stream, ''))) = 'common';

DELETE exam_subject_map
FROM `exam_subject_streams` exam_subject_map
INNER JOIN `streams` st ON st.id = exam_subject_map.stream_id
WHERE LOWER(TRIM(COALESCE(st.stream, ''))) = 'common';

DELETE class_map
FROM `exam_class_streams` class_map
INNER JOIN `streams` st ON st.id = class_map.stream_id
WHERE LOWER(TRIM(COALESCE(st.stream, ''))) = 'common';

DELETE academic_map
FROM `academic_stream_class_sections` academic_map
INNER JOIN `streams` st ON st.id = academic_map.stream_id
WHERE LOWER(TRIM(COALESCE(st.stream, ''))) = 'common';

UPDATE `streams`
SET `is_active` = 'no', `updated_at` = CURRENT_DATE
WHERE LOWER(TRIM(COALESCE(`stream`, ''))) = 'common';
