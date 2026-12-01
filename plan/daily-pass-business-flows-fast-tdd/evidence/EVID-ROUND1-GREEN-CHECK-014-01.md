# EVID-ROUND1-GREEN-CHECK-014-01

Stage: 005
Task: TASK-006
Check: CHECK-014
Command: make dev-test-filter app=service filter=ShowSubscriberStatusTest
Exit code: 0
Observed at: 2026-11-30T23:10:01Z
Gate: none
Verified manifest SHA-256: none

Expected: Известный, неизвестный и неверный идентификаторы дают 200, 404 и 422; чтение не меняет состояние.

Observed: Проверено чтение штатного демоабонента до первого действия. Tests:    4 passed (53 assertions) Запуск завершён 2026-11-30T23:09:16.321Z. SHA-256 исходного локального протокола — 79009282361d7b818ea5c0548baa55917031331535fa43f69f6eb821f4f6ac97.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
