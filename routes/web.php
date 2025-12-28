    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\ChatController;


    // Route::get('/', function () {
    //     return view('welcome');
    // });
    Route::get('', function () {
        return view('chat');
    })->name('chat.ui');

    Route::any('/chat', [ChatController::class, 'chat'])->name('chat.send');   