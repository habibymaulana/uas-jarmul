<?php
/**
 * Folio Jarmul — Vercel Serverless PHP Entry Point
 *
 * Meneruskan seluruh permintaan HTTP ke front controller `app/router.php`.
 *
 * @package   FolioJarmul
 * @author    Muhammad Abdillah
 * @version   1.0.0
 */

declare(strict_types=1);

require dirname(__DIR__) . '/app/router.php';
