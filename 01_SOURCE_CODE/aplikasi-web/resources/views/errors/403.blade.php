@include('errors.layout', [
    'code' => 403,
    'icon' => 'shield-lock',
    'heading' => 'Akses ditolak',
    'message' => $exception->getMessage() ?: 'Anda tidak memiliki akses ke halaman ini.',
])
