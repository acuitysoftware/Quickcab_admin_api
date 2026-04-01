<x-layout.admin-layout :title="$title">

    <style>
        /*  .gm-style img {
        max-width: 70px !important;
    } */
    </style>
    <div class="content">
        <div class="page-header">
            <x-admin.breadcrumbs title="{{ $title }}" />
            <div class="page-btn">
                {{-- <a href="{{ $create_url }}" class="btn btn-added"><i data-feather="plus-circle" class="me-2"></i>Add
                    New</a> --}}
            </div>
        </div>
        <!-- /product list -->
        <div class="card table-list-card">
            <div class="card-body">
                <div class="card" id="filter_inputs" style="display: block;">
                    <div class="card-body pb-0">
                        <div class="place-autocomplete-card" id="place-autocomplete-card">
                            <p>Search for a place here:</p>
                        </div>
                    </div>
                </div>

                {{-- Div --}}
                <div class="row">
                    <div class="col-md-12 ">
                        <div id="map" style='height:600px'></div>

                    </div>
                </div>
                {{-- Div --}}
            </div>
        </div>
        <!-- /product list -->

    </div>
    @push('scripts')
        <script>
            setTimeout((function() {
                console.log('driverlocations');
            }), 25000);
            (g => {
                var h, a, k, p = "The Google Maps JavaScript API",
                    c = "google",
                    l = "importLibrary",
                    q = "__ib__",
                    m = document,
                    b = window;
                b = b[c] || (b[c] = {});
                var d = b.maps || (b.maps = {}),
                    r = new Set,
                    e = new URLSearchParams,
                    u = () => h || (h = new Promise(async (f, n) => {
                        await (a = m.createElement("script"));
                        e.set("libraries", [...r] + "");
                        for (k in g) e.set(k.replace(/[A-Z]/g, t => "_" + t[0].toLowerCase()), g[k]);
                        e.set("callback", c + ".maps." + q);
                        a.src = `https://maps.${c}apis.com/maps/api/js?` + e;
                        d[q] = f;
                        a.onerror = () => h = n(Error(p + " could not load."));
                        a.nonce = m.querySelector("script[nonce]")?.nonce || "";
                        m.head.append(a)
                    }));
                d[l] ? console.warn(p + " only loads once. Ignoring:", g) : d[l] = (f, ...n) => r.add(f) && u().then(() =>
                    d[l](f, ...n))
            })
            ({
                key: "AIzaSyBnMwjih2zOb96_IP8xxL9WZw2WCoRkui8",
                v: "beta"
            });
        </script>


        <script>
            let map;
            let markers = {};
            let AdvancedMarkerElementRef;
            let PinElementRef;
            async function initMap(lat, lng) {

                const [mapsLib, markerLib] = await Promise.all([
                    google.maps.importLibrary("maps"),
                    google.maps.importLibrary("marker"),
                    google.maps.importLibrary("places"),
                ]);

                const {
                    Map,
                    InfoWindow
                } = mapsLib;
                const {
                    AdvancedMarkerElement,
                    PinElement
                } = markerLib;

                // store globally
                AdvancedMarkerElementRef = AdvancedMarkerElement;
                PinElementRef = PinElement;

                map = new Map(document.getElementById("map"), {
                    zoom: 18,
                    center: {
                        lat: lat,
                        lng: lng
                    },
                    mapId: "10f0b64f4b683355",
                    mapTypeId: "roadmap",
                });

                const placeAutocomplete = new google.maps.places.PlaceAutocompleteElement();

                //@ts-ignore
                placeAutocomplete.id = "place-autocomplete-input";

                const card = document.getElementById("place-autocomplete-card");

                //@ts-ignore
                card.appendChild(placeAutocomplete);
                map.controls[google.maps.ControlPosition.TOP_LEFT].push(card);
                // Create the marker and infowindow
                marker = new google.maps.marker.AdvancedMarkerElement({
                    map,
                });
                const infoWindow = new InfoWindow();
                // Add the gmp-placeselect listener, and display the results on the map.
                //@ts-ignore
                placeAutocomplete.addEventListener('gmp-select', async ({
                    placePrediction
                }) => {
                    const place = placePrediction.toPlace();
                    await place.fetchFields({
                        fields: ['displayName', 'formattedAddress', 'location']
                    });
                    // If the place has a geometry, then present it on a map.
                    if (place.viewport) {
                        map.fitBounds(place.viewport);
                    } else {
                        map.setCenter(place.location);
                        map.setZoom(18);
                    }
                    /* let content = '<div id="infowindow-content">' +
                        '<span id="place-displayname" class="title">' + place.displayName + '</span><br />' +
                        '<span id="place-address">' + place.formattedAddress + '</span>' +
                        '</div>';
                    updateInfoWindow(content, place.location);
                    marker.position = place.location; */
                });

                // start live updates
                updateVehicles();
                setInterval(updateVehicles, 10000);
            }
            getLocation();

            function getLocation() {
                console.log('getLocation');
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(showPosition, showError);
                } else {
                    initMap(24.8108, 93.9386);
                    x.innerHTML = "Geolocation is not supported by this browser.";
                }
            }
            async function showPosition(position) {

                initMap(position.coords.latitude, position.coords.longitude);

            }

            function showError(error) {
                initMap(24.8108, 93.9386);
            }
        </script>

        <script>
            function updateVehicles() {
                $.ajax({
                    url: "{{ route('getVehicles') }}",
                    type: "POST",
                    data: {
                        '_token': '{{ @csrf_token() }}'
                    },
                    dataType: "json",
                    success: function(vehicles) {


                        vehicles.forEach((vehicle, i) => {

                            const pos = {
                                lat: parseFloat(vehicle.lat),
                                lng: parseFloat(vehicle.lng)
                            };



                            // ✅ UPDATE
                            if (markers[vehicle.id]) {
                                markers[vehicle.id].position = pos;
                            }
                            // ✅ CREATE
                            else {
                                const beachFlagImg = document.createElement("img");
                                beachFlagImg.src = vehicle.category_image
                                beachFlagImg.style.width = "40px";
                                beachFlagImg.style.height = "40px";
                                beachFlagImg.style.objectFit = "contain";
                                /* beachFlagImg.src =
                                    "{{ url('public/assets/images/carmaker.png') }}"; */
                                const pin = new PinElementRef({
                                    glyphText: `${i + 1}`, // ✅ FIX
                                    background: "#4285F4",
                                    glyphColor: "#fff",
                                    scale: 1.2
                                });

                                const marker = new AdvancedMarkerElementRef({
                                    map: map,
                                    position: pos,
                                    content: beachFlagImg, // ✅ USE PIN
                                    title: `Hleeikfdjdffdk`,
                                });
                                markers[vehicle.id] = marker;
                            }
                        });

                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error:", error);
                    }
                });
            }
        </script>
    @endpush

</x-layout.admin-layout>
