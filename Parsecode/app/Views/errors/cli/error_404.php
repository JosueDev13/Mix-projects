<?php

use CodeIgniter\CLI\CLI;

CLI::error('Error al cargar la página: ' . $code);
CLI::write($message);
CLI::newLine();
