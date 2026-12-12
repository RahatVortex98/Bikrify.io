@include('errors.layout', ['code' => $exception->getStatusCode(), 'scene' => 'smoke', 'heading' => 'Something broke on our side', 'message' => 'Try again in a few minutes.'])
