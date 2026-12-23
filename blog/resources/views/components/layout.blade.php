<!DOCTYPE>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="row">
        <div class="col">
            <div class="d-flex justify-content-center align-items-center min-vh-100">
                <div class="container">
                    <div class="border border-black border-3 rounded-5 bg-danger w-75 p-5 mx-auto">
                        <div class="border border-black bg-light p-3">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="d-flex justify-content-center align-items-center min-vh-100">
                <div class="container">
                    <div class="border border-black border-3 rounded-5 bg-danger w-50 p-5">
                        <div class="border border-black bg-light p-3">
                            <div class="row">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-text">
                                            <div class="d-flex justify-content-center">
                                                <div class="fs-3 fw-bold text-decoration-underline">
                                                    Liste aller Pokemon
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-text">
                                            <div class="row">
                                                <div class="d-flex justify-content-center">
                                                    <div class="col">
                                                        ID
                                                    </div>
                                                    <div class="col">
                                                        Sprite
                                                    </div>
                                                    <div class="col">
                                                        Name
                                                    </div>
                                                    <div class="col">
                                                        Typ 1
                                                    </div>
                                                    <div class="col">
                                                        Typ 2
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-text">
                                            <div class="row">
                                                <div class="d-flex justify-content-center">
                                                    <div class="col">
                                                        1
                                                    </div>
                                                    <div class="col">
                                                        <div class="w-50">
                                                            <img src="{{ asset('images/types/grass_type.png') }}" class="card-img">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        Bisasam
                                                    </div>
                                                    <div class="col">
                                                        Pflanze
                                                    </div>
                                                    <div class="col">
                                                        Gift
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</body>

</html>