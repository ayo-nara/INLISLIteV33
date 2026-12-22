<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Unpack DataTables JSON payload (`dt_payload`) sent via POST into POST/REQUEST globals.
 *
 * Keeps DataTables requests short and free of `columns[...][...]` query strings
 * that trigger strict WAF rules (e.g. F5 BIG-IP ASM / ModSecurity) on public servers.
 */
class DataTablePayloadFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! $request instanceof IncomingRequest) {
            return null;
        }

        $payload = $request->getPost('dt_payload');
        if (! is_string($payload) || $payload === '') {
            return null;
        }

        $raw = $payload;
        if (strpos($raw, '{') !== 0) {
            $b64 = base64_decode($raw, true);
            if ($b64 !== false) {
                $raw = $b64;
            }
        }

        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            return null;
        }

        unset($_POST['dt_payload'], $_REQUEST['dt_payload']);

        $_POST    = array_merge($_POST, $decoded);
        $_REQUEST = array_merge($_REQUEST, $decoded);

        $request->setGlobal('post', $_POST);
        $request->setGlobal('request', $_REQUEST);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
