<?php

// Arquivo: processa.php primário ponto de entrada para o processamento da calculadora


require_once __DIR__ . "/controller/CalculadoraController.php";

$controller = new CalculadoraController();
$controller->processar();

