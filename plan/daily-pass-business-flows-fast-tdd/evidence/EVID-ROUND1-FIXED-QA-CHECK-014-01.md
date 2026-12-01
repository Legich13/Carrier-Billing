# EVID-ROUND1-FIXED-QA-CHECK-014-01

Stage: 005
Task: TASK-006
Check: CHECK-014
Command: make dev-test-filter app=service filter=ShowSubscriberStatusTest
Exit code: 0
Observed at: 2026-11-30T23:16:54Z
Gate: none
Verified manifest SHA-256: none

Expected: Известный, неизвестный и неверный идентификаторы дают 200, 404 и 422; чтение не меняет состояние.

Observed: Проверено чтение штатного демоабонента до первого действия. Tests:    4 passed (53 assertions) Запуск завершён 2026-11-30T23:16:37.574Z. SHA-256 исходного локального протокола — f0fcacf6f89e1e241d146b7afb6478e5b37205f3842d01c9336b3c5ed6e4562e.

Redacted: yes
Limitations: Целевая повторная проверка при доработке реализации.
