# EVID-ROUND1-README-DEMO

Stage: 005
Task: none
Check: none
Command: sh /private/tmp/dp-readme-demo.bsebIp/verify.sh
Exit code: 0
Observed at: 2026-11-30T23:08:54Z
Gate: none
Verified manifest SHA-256: none

Expected: Проверка выполняется со всеми включёнными утверждениями и завершается успешно.

Observed: Прежний блок преждевременно сбрасывал код mock, и воркер выполнял успешный дебет. При вставке исправленного примера команды дождались E1326 в финансовой сверке и SUSPENDED при E1308 до возврата S1000. В истории каждого тестового абонента осталась одна попытка и ноль фактических дебетов. SHA-256 локального вывода baacfd9adbda4ad1205fa187d667e69ca84ec1fd737b11867366f7865ca6c3c7.

Redacted: yes
Limitations: Указанный профиль проверки и текущий набор входных файлов.
