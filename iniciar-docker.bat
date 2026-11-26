@echo off
title SGE - Inicializador Docker
echo ======================================================
echo    Iniciando SGE via Docker Compose...
echo ======================================================
echo.

cd /d "%~dp0"

:: Verifica se o Docker esta instalado e rodando
docker info >nul 2>&1
if %errorlevel% neq 0 (
    echo [X] Erro: O Docker nao esta em execucao ou nao foi encontrado.
    echo     Inicie o Docker Desktop e tente novamente.
    pause
    exit /b 1
)

echo [1/2] Construindo e iniciando os conteineres (app, webserver, db)...
docker compose up -d --build
if %errorlevel% neq 0 (
    echo [X] Falha ao subir os conteineres.
    pause
    exit /b 1
)

echo.
echo [2/2] Aguardando inicializacao do banco e migracoes...
timeout /t 5 /nobreak >nul

start http://localhost:8000

echo ======================================================
echo    SGE rodando em http://localhost:8000
echo    Para ver os logs: docker compose logs -f app
echo    Para encerrar:    docker compose down
echo ======================================================
pause
