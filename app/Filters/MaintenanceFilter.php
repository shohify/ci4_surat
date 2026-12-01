<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class MaintenanceFilter implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not return anything during
     * normal execution. However, when an abnormal state
     * is found, it should return an instance of
     * CodeIgniter\HTTP\Response. If it does, script
     * execution will end and that Response will be
     * sent back to the client, allowing for error pages,
     * redirects, etc.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return RequestInterface|ResponseInterface|string|void
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Konversi nilai .env ke boolean murni
        $isMaintenance = filter_var(env('app.maintenance', false), FILTER_VALIDATE_BOOLEAN);

        if (! $isMaintenance) {
            return;
        }

        // Pastikan request adalah IncomingRequest (HTTP web/API, bukan CLI)
        if (! $request instanceof IncomingRequest) {
            return;
        }

        // Bypass menggunakan secret token via URL (?secret=token_rahasia)
        $secret  = (string) env('app.maintenanceSecret', '');
        $session = session();

        if ($secret !== '' && $request->getGet('secret') === $secret) {
            $session->set('maintenance_bypass', true);
        }

        if ($session->get('maintenance_bypass') === true) {
            return;
        }

        // Bypass berdasarkan IP tertentu (kosongkan di .env jika ingin menguji tampilan maintenance di localhost)
        $allowedIpsRaw = (string) env('app.maintenanceAllowedIps', '');
        if ($allowedIpsRaw !== '') {
            $allowedIps = array_map('trim', explode(',', $allowedIpsRaw));
            if (in_array($request->getIPAddress(), $allowedIps, true)) {
                return;
            }
        }

        // Response JSON 503 untuk request AJAX / API
        if ($request->isAJAX() || str_starts_with($request->getUri()->getPath(), 'api/')) {
            return service('response')
                ->setStatusCode(503)
                ->setJSON([
                    'status'  => 503,
                    'message' => 'Sistem sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.',
                ]);
        }

        // Tampilkan halaman view maintenance dengan status HTTP 503
        return service('response')
            ->setStatusCode(503)
            ->setBody(view('errors/maintenance'));
    }

    /**
     * Allows After filters to inspect and modify the response
     * object as needed. This method does not allow any way
     * to stop execution of other after filters, short of
     * throwing an Exception or Error.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return ResponseInterface|void
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}
