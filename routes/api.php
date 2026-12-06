
<?php

use App\Http\Controllers\Api\AssessmentController;
use App\Http\Controllers\Api\BlockchainBootstrapController;
use App\Http\Controllers\Api\BlockchainConsensusController;
use App\Http\Controllers\Api\BlockchainNodeController;
use App\Http\Controllers\Api\BlockchainPeerController;
use App\Http\Controllers\Api\BlockchainRecordController;
use App\Http\Controllers\Api\HasilAssessmentController;
use App\Http\Controllers\Api\KaryawanController;
use App\Http\Controllers\Api\PengembanganController;
use App\Http\Controllers\Api\ReportingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API KARYAWAN
|--------------------------------------------------------------------------
*/

Route::get(
    '/karyawan',
    [KaryawanController::class, 'index']
)->name('api.karyawan.index');

Route::get(
    '/karyawan/{id}',
    [KaryawanController::class, 'show']
)->name('api.karyawan.show');

/*
|--------------------------------------------------------------------------
| API ASSESSMENT
|--------------------------------------------------------------------------
*/

Route::get(
    '/assessments',
    [AssessmentController::class, 'index']
)->name('api.assessments.index');

Route::get(
    '/assessments/{id}',
    [AssessmentController::class, 'show']
)->name('api.assessments.show');

/*
|--------------------------------------------------------------------------
| PROTECTED HRD API
|--------------------------------------------------------------------------
*/

Route::middleware([
    'web',
    'auth',
    'role:hrd',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | BLOCKCHAIN LEDGER UTAMA
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/blockchain-records',
        [BlockchainRecordController::class, 'index']
    )->name('api.blockchain-records.index');

    Route::get(
        '/blockchain-records/{id}',
        [BlockchainRecordController::class, 'show']
    )->name('api.blockchain-records.show');

    /*
    |--------------------------------------------------------------------------
    | HASIL ASSESSMENT
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/hasil-assessment',
        [HasilAssessmentController::class, 'index']
    )->name('api.hasil-assessment.index');

    Route::get(
        '/hasil-assessment/{id}',
        [HasilAssessmentController::class, 'show']
    )->name('api.hasil-assessment.show');

    /*
    |--------------------------------------------------------------------------
    | PENGEMBANGAN KARYAWAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/pengembangan',
        [PengembanganController::class, 'index']
    )->name('api.pengembangan.index');

    Route::get(
        '/pengembangan/{id}',
        [PengembanganController::class, 'show']
    )->name('api.pengembangan.show');

});

/*
|--------------------------------------------------------------------------
| DATA WAREHOUSE REPORTING API
|--------------------------------------------------------------------------
*/

Route::prefix('reporting')
    ->name('api.reporting.')
    ->group(function () {

        Route::get(
            '/',
            [ReportingController::class, 'index']
        )->name('index');

        Route::get(
            '/ringkasan',
            [ReportingController::class, 'ringkasan']
        )->name('ringkasan');

        Route::get(
            '/assessment',
            [ReportingController::class, 'assessment']
        )->name('assessment');

        Route::get(
            '/pengembangan',
            [ReportingController::class, 'pengembangan']
        )->name('pengembangan');

        Route::get(
            '/riwayat-jabatan',
            [ReportingController::class, 'riwayatJabatan']
        )->name('riwayat-jabatan');

        Route::get(
            '/riwayat-skill',
            [ReportingController::class, 'riwayatSkill']
        )->name('riwayat-skill');

    });

/*
|--------------------------------------------------------------------------
| BLOCKCHAIN NODE API
|--------------------------------------------------------------------------
|
| Endpoint komunikasi jaringan Blockchain.
| Autentikasi Bearer Token ditangani oleh controller.
|
*/

Route::prefix('node')
    ->name('api.node.')
    ->middleware('throttle:120,1')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | NODE HEALTH
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/health',
            [BlockchainNodeController::class, 'health']
        )->name('health');

        /*
        |--------------------------------------------------------------------------
        | NODE IDENTITY
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/identity',
            [BlockchainNodeController::class, 'identity']
        )->name('identity');

        /*
        |--------------------------------------------------------------------------
        | BLOCKCHAIN HEAD
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/head',
            [BlockchainNodeController::class, 'head']
        )->name('head');

        /*
        |--------------------------------------------------------------------------
        | BLOCKCHAIN LEDGER
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/ledger',
            [BlockchainNodeController::class, 'ledger']
        )->name('ledger');

        /*
        |--------------------------------------------------------------------------
        | BLOCKCHAIN VERIFICATION
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/verify',
            [BlockchainNodeController::class, 'verify']
        )->name('verify');

        /*
        |--------------------------------------------------------------------------
        | RECEIVE BLOCK
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/blocks',
            [BlockchainNodeController::class, 'store']
        )->name('blocks.store');

    });

/*
|--------------------------------------------------------------------------
| BLOCKCHAIN INITIAL SYNCHRONIZATION
|--------------------------------------------------------------------------
*/

Route::post(
    '/node/bootstrap',
    [BlockchainBootstrapController::class, 'store']
)
    ->middleware('throttle:10,1')
    ->name('api.node.bootstrap');

/*
|--------------------------------------------------------------------------
| BLOCKCHAIN PEER-TO-PEER API
|--------------------------------------------------------------------------
*/

Route::prefix('node/peers')
    ->name('api.node.peers.')
    ->middleware('throttle:30,1')
    ->group(function () {

        Route::get(
            '/',
            [BlockchainPeerController::class, 'index']
        )->name('index');

        Route::get(
            '/discover',
            [BlockchainPeerController::class, 'discover']
        )->name('discover');

        Route::get(
            '/compare',
            [BlockchainPeerController::class, 'compare']
        )->name('compare');

        Route::get(
            '/{peerId}/health',
            [BlockchainPeerController::class, 'health']
        )->name('health');

        Route::get(
            '/{peerId}/compare',
            [BlockchainPeerController::class, 'comparePeer']
        )->name('compare-peer');

    });

/*
|--------------------------------------------------------------------------
| BLOCKCHAIN CONSENSUS API
|--------------------------------------------------------------------------
|
| Endpoint untuk mekanisme Signed Quorum Consensus.
| Minimum persetujuan validator mengikuti konfigurasi Blockchain.
|
*/

Route::prefix('node/consensus')
    ->name('api.node.consensus.')
    ->middleware('throttle:60,1')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | CONSENSUS STATUS
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/status',
            [BlockchainConsensusController::class, 'status']
        )->name('status');

        /*
        |--------------------------------------------------------------------------
        | VALIDATOR VOTING
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/vote',
            [BlockchainConsensusController::class, 'vote']
        )->name('vote');

        /*
        |--------------------------------------------------------------------------
        | BLOCK COMMIT
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/commit',
            [BlockchainConsensusController::class, 'commit']
        )->name('commit');

        /*
        |--------------------------------------------------------------------------
        | CONSENSUS CERTIFICATE
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/certificate/{blockNumber}',
            [BlockchainConsensusController::class, 'certificate']
        )
            ->whereNumber('blockNumber')
            ->name('certificate');

    });
