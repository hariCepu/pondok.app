<?php

namespace App\Http\Controllers;

use App\Filament\Pages\LaporanKamarTerisi;
use App\Support\LaporanKamarTerisiService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LaporanKamarTerisiExportController extends Controller
{
    public function __invoke(Request $request): BinaryFileResponse
    {
        abort_unless(LaporanKamarTerisi::canAccess(), 403);

        $filters = LaporanKamarTerisiService::filtersFromRequest($request);
        $report = LaporanKamarTerisiService::getReport($filters);

        $temporaryBase = tempnam(sys_get_temp_dir(), 'laporan-kamar-terisi-');
        abort_if($temporaryBase === false, 500);

        $temporaryPath = $temporaryBase.'.xlsx';

        try {
            LaporanKamarTerisiService::exportXlsx($report, $temporaryPath);
        } catch (\Throwable $exception) {
            @unlink($temporaryBase);
            @unlink($temporaryPath);

            throw $exception;
        }

        @unlink($temporaryBase);

        return response()
            ->download($temporaryPath, LaporanKamarTerisiService::downloadFilename(), [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }
}
