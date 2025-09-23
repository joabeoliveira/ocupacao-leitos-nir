@echo off
cd /d "E:\apps\ocupacao-leitos-nir"
php scripts/importar_leitos_xls.php RelacaoLeitos.xls
pause