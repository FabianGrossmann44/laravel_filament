<x-layout>
    <div class="border bg-yellow">
        test
    </div>
    <div class="row pb-5">
        <div class="col">
            <div class="border border-dark d-flex flex-column h-100 p-3 gap-3">
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text d-flex justify-content-center text-decoration-underline fs-3 fw-bold">
                                Sprites
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="card">
                            <div class="card-body">
                                <img src="{{ asset('../images/types/fairy_type.png') }}" class="card-img">
                                <div class="d-flex justify-content-center">
                                    <p class="card-text pt-3 fst-italic">Default</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card">
                            <div class="card-body">
                                <img src="{{ asset('images/types/bug_type.png') }}" class="card-img">
                                <div class="d-flex justify-content-center">
                                    <p class="card-text pt-3 fst-italic">Shiny</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="container">
                <div class="border border-dark d-flex flex-column h-100 p-3">
                    <div class="col">
                        <div class="card">
                            <div class="card-body">
                                <p class="card-text d-flex justify-content-center fs-3 fw-bold text-decoration-underline">
                                    Description
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center">
                        <div class="col">
                            <div class="card">
                                <div class="card-body p-5">
                                    <p class="card-text">ipsilum epsilum opsilum</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row pb-5">
        <div class="col">
            <div class="row">
                <div class="container">
                    <div class="border border-dark d-flex flex-column p-2 gap-3">
                        <div class="row">
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <p class="card-text d-flex justify-content-center text-decoration-underline fs-3 fw-bold">
                                            ID
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <p class="card-text d-flex justify-content-center text-decoration-underline fs-3 fw-bold">
                                            Name
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <p class="card-text d-flex justify-content-center fw-bold">
                                            1
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <p class="card-text d-flex justify-content-center fw-bold">
                                            Bulbasaur
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="container">
                <div class="border border-dark d-flex flex-column p-2 gap-3">
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text d-flex justify-content-center text-decoration-underline fs-3 fw-bold">
                                Typen
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    <p class="card-text d-flex justify-content-center fw-bold">
                                        Pflanze
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    <p class="card-text d-flex justify-content-center fw-bold">
                                        Gift
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row pb-5">
        <div class="col">
            <div class="row">
                <div class="container">
                    <div class="border border-dark d-flex flex-column p-2 gap-3">
                        <div class="card">
                            <div class="card-body">
                                <p class="card-text d-flex justify-content-center text-decoration-underline fs-3 fw-bold">
                                    Evolution
                                </p>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <p class="card-text d-flex justify-content-center fw-bold">
                                    Ivysaur
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="container">
                <div class="border border-dark d-flex flex-column p-2 gap-3">
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text d-flex justify-content-center text-decoration-underline fs-3 fw-bold">
                                Erster Erscheinung
                            </p>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text d-flex justify-content-center fw-bold">
                                Rot/Blau/Gelb
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>