<?php
// Maklum balaas JSON bergaya REST | REST-style JSON response
date_default_timezone_set('Asia/Kuala_Lumpur');
header('Content-Type: application/json; charset=utf-8');
$system_status = [
 'status' => 'success',
 'course' => 'DFP40443 Full Stack Web Development',
 'server' => [
