<?php
/**
 * Includere prima di </head>. Opzionale: impostare $csr_ai_page (canonical, title, description, …).
 */
require_once __DIR__ . '/ai-discovery.php';
csr_render_ai_head(isset($csr_ai_page) && is_array($csr_ai_page) ? $csr_ai_page : []);
