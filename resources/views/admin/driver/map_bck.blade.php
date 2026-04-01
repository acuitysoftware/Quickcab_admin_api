<x-layout.admin-layout :title="$title">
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
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">

                                    <label>Search Location</label>
                                    <input type="text" name="search_location" placeholder="Search Locations"
                                        class="form-control" value="{{ old('city') }}" id="search_location">
                                    <div id="currloc"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Div --}}
                <div class="row">
                    <div class="col-md-12 ">
                        <div id="map" style='height:400px'></div>

                    </div>
                </div>
                {{-- Div --}}
            </div>
        </div>
        <!-- /product list -->

    </div>
    @push('scripts')
        <script async defer type="text/javascript"
            src="https://maps.googleapis.com/maps/api/js?v=3&key=AIzaSyCvCI4Qq8me4FvVZFN22nvCDIb_hjEmZpc&callback=initialize">
        </script>
        <script type="text/javascript">
            // necessary variables
            function searchmapautocomplete() {
        let geocoder = new google.maps.Geocoder();
        let textaddress = "";
        let maxdistance = 1200;
        // let image =
        //     "https://www.quickcabtaxiservice.com/public/lib/images/carmarkeradmin.png";
        let image =  {
            url: "https://www.quickcabtaxiservice.com/storage/app/public/carmarker.png",
            size : new google.maps.Size(25,40),
            scaledSize: new google.maps.Size(25,40)

        }
        let center = { lat: latx, lng: lngx };
        // Create a bounding box with sides ~10km away from the center point
        /*let defaultBounds = {
            north: center.lat + 0.1,
            south: center.lat - 0.1,
            east: center.lng + 0.1,
            west: center.lng - 0.1,
        };*/

        let inputfield = document.getElementById('search_location');
        var options = {
		        types: ['(cities)'],
		        componentRestrictions: {country: "in"}
 		    };
        let autocomplete = new google.maps.places.SearchBox(inputfield,options);
        console.log('autocomplete');
        console.log(autocomplete);
            }
            var map;
            var infoWindow;
            var markers = [];
            var markersData = [];
            @foreach ($locations as $key => $location)
                var lat = "{{ $location['lat'] }}";
                var lng = "{{ $location['lng'] }}";
                var name = "{{ $location['name'] }}";
                var email = "{{ $location['email'] }}";
                var phone = "{{ $location['phone'] }}";
                var registration_no = "{{ $location['registration_no'] }}";
                var driverdata = {
                    lat: lat,
                    lng: lng,
                    name: name,
                    email: email,
                    phone: phone,
                    registration_no: registration_no
                }
                markersData.push(driverdata);
            @endforeach
            console.log('markersData');
            console.log(driverdata);
            console.log(markersData);
            /* // markersData variable stores the information necessary to each marker
            var markersData = [{
                    lat: 22.572645,
                    lng: 88.363892,
                    name: "Jayasurya Tex",
                    email: "Anna strret",
                    phone: "Chennai",
                    registration_no: "625789" // don't insert comma in the last item of each marker
                },
                {
                    lat: 26.9124,
                    lng: 75.7873,
                    name: "Ram Tex",
                    email: "65 Kovalan strret",
                    phone: "Chennai",
                    registration_no: "625001" // don't insert comma in the last item of each marker
                },
                {
                    lat: 22.2587,
                    lng: 71.1924,
                    name: "Niva Tex",
                    email: "75 small bazar street",
                    phone: "Trichy",
                    registration_no: "698547" // don't insert comma in the last item of each marker
                } // don't insert comma in the last item
            ]; */


            function initialize() {
                var mapOptions = {
                    center: new google.maps.LatLng(22.2587, 71.1924),
                    zoom: 9,
                    mapTypeId: 'roadmap',
                };

                map = new google.maps.Map(document.getElementById('map'), mapOptions);

                // a new Info Window is created
                infoWindow = new google.maps.InfoWindow();

                // Event that closes the Info Window with a click on the map
                google.maps.event.addListener(map, 'click', function() {
                    infoWindow.close();
                });

                // Finally displayMarkers() function is called to begin the markers creation
                displayMarkers();
            }

            // This function will iterate over markersData array
            // creating markers with createMarker function
            function displayMarkers() {

                // this variable sets the map bounds according to markers position
                var bounds = new google.maps.LatLngBounds();

                // for loop traverses markersData array calling createMarker function for each marker 
                for (var i = 0; i < markersData.length; i++) {

                    var latlng = new google.maps.LatLng(markersData[i].lat, markersData[i].lng);
                    var name = markersData[i].name;
                    var email = markersData[i].email;
                    var phone = markersData[i].phone;
                    var registration_no = markersData[i].registration_no;

                    createMarker(latlng, name, email, phone, registration_no);

                    // marker position is added to bounds variable
                    bounds.extend(latlng);
                }

                // Finally the bounds variable is used to set the map bounds
                // with fitBounds() function
                map.fitBounds(bounds);
            }

            // This function creates each marker and it sets their Info Window content
            function createMarker(latlng, name, email, phone, registration_no) {
                let marker_img = {
                    url: "{{ url('public/assets/images/car-maker.png') }}",
                    size: new google.maps.Size(20, 20),
                    scaledSize: new google.maps.Size(20, 20)

                }
                var marker = new google.maps.Marker({
                    map: map,
                    position: latlng,
                    title: name,
                    icon: marker_img,
                });

                marker.tag = phone;
                markers.push(marker);

                // This event expects a click on a marker
                // When this event is fired the Info Window content is created
                // and the Info Window is opened.
                google.maps.event.addListener(marker, 'click', function() {

                    // Creating the content to be inserted in the infowindow
                    var iwContent = '<div id="iw_container">' +
                        '<div class="iw_title">' + name + '</div>' +
                        '<div class="iw_content">' + email + '<br />' +
                        phone + '<br />' +
                        registration_no + '</div></div>';

                    // including content to the Info Window.
                    infoWindow.setContent(iwContent);

                    // opening the Info Window in the current map and at the current marker location.
                    infoWindow.open(map, marker);
                });
            }

            function filterMarkersByTag(tagName) {
                var bounds = new google.maps.LatLngBounds();

                markers.forEach(function(marker) {
                    marker.setMap(null);
                });

                var filtered = markers.filter(function(marker) {
                    return marker.tag === tagName;
                });

                if (filtered && filtered.length) {
                    filtered.forEach(function(marker) {
                        bounds.extend(marker.getPosition());
                        marker.setMap(map);
                    });

                    map.fitBounds(bounds);
                }
            }
        </script>
    @endpush

</x-layout.admin-layout>
