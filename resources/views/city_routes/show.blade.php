<x-app-layout>
    <h2>
        {{ $cityRoute->fromCity->name }} → {{ $cityRoute->toCity->name }}
    </h2>

    <div id="map"></div>

    <div id="route-info"></div>

    <div id="route-list">
        <h3>მარშრუტი:</h3>
        <ul>
            <li>{{ $cityRoute->fromCity->name }}</li>
            @foreach($cityRoute->landmarks as $landmark)
                <li>
                    {{ $landmark->name }}
                    <button onclick="openLandmarkModal({{ $landmark->id }})">👁</button>
                    {{ $landmark->travel_time ?? 0 }} წთ
                </li>
            @endforeach
            <li>{{ $cityRoute->toCity->name }}</li>
        </ul>
    </div>


    <p>
        <a href="https://www.google.com/maps/dir/?api=1&origin={{ $cityRoute->fromCity->name }}&destination={{ $cityRoute->toCity->name }}&waypoints={{ $cityRoute->landmarks->pluck('name')->implode('|') }}"
           target="_blank">გახსენი Google Maps-ში 🚗</a>
    </p>


    <div id="landmarkModal" class="custom-modal-overlay">
        <div class="custom-modal-window">
            <div class="custom-modal-header">
                <h5 id="landmarkTitle"></h5>
                <button class="close-btn" onclick="closeLandmarkModal()">×</button>
            </div>
            <div class="custom-modal-body" id="landmarkContent"></div>
        </div>
    </div>

    <script>
        var routeCoordinates = @json($coordinates);
        var landmarks = @json($cityRoute->landmarks);

        function initMap() {
            var map = new google.maps.Map(document.getElementById('map'), {
                zoom: 7,
                center: routeCoordinates.length ? { lat: routeCoordinates[0].lat, lng: routeCoordinates[0].lng } : {lat: 41.7151, lng: 44.8271}
            });

            var directionsService = new google.maps.DirectionsService();
            var directionsRenderer = new google.maps.DirectionsRenderer({
                map: map,
                suppressMarkers: false
            });

            if (routeCoordinates.length >= 2) {
                var origin = routeCoordinates[0];
                var destination = routeCoordinates[routeCoordinates.length - 1];

                var waypoints = routeCoordinates.slice(1, -1).map(function(point) {
                    return {
                        location: { lat: point.lat, lng: point.lng },
                        stopover: true
                    };
                });

                directionsService.route({
                    origin: { lat: origin.lat, lng: origin.lng },
                    destination: { lat: destination.lat, lng: destination.lng },
                    waypoints: waypoints,
                    travelMode: google.maps.TravelMode.DRIVING
                }, function(response, status) {
                    if (status === 'OK') {
                        directionsRenderer.setDirections(response);

                        var route = response.routes[0].legs;
                        var totalTime = 0;
                        var totalDistance = 0;

                        route.forEach(function(leg) {
                            totalTime += leg.duration.value;
                            totalDistance += leg.distance.value;
                        });

                   
                        var landmarksExtraMinutes = 0;
                        landmarks.forEach(function(lm) {
                            landmarksExtraMinutes += lm.travel_time ?? 0;
                        });

                    
                        var totalTimeWithStops = totalTime + (landmarksExtraMinutes * 60);
                        var hours = Math.floor(totalTimeWithStops / 3600);
                        var minutes = Math.floor((totalTimeWithStops % 3600) / 60);
                        var km = (totalDistance / 1000).toFixed(1);

                        getReturnTime(origin, destination, function(backData) {
                   
                            var fullKm = (parseFloat(km) + parseFloat(backData.distance)).toFixed(1);
                            var infoDiv = document.getElementById('route-info');
                            infoDiv.innerHTML = `
                                <b>წინ მანძილი:</b> ${km} კმ<br>
                                <b>წინ დრო (ღირსშესანიშნაობებით):</b> ${hours}სთ ${minutes}წთ<br>
                                <b>ღირსშესანიშნაობების დამატებითი დრო:</b> ${landmarksExtraMinutes} წთ<br>
                                <b>უკან დაბრუნება:</b> ${backData.text} (${backData.distance})<br>
                                <hr>
                                <b>სრული ჯამი:</b> ${fullKm} კმ (წინ + უკან)
                            `;
                        });
                    }
                });
            }
        }

        function getReturnTime(origin, destination, callback) {
            var service = new google.maps.DistanceMatrixService();

            service.getDistanceMatrix({
                origins: [{lat: destination.lat, lng: destination.lng}],
                destinations: [{lat: origin.lat, lng: origin.lng}],
                travelMode: google.maps.TravelMode.DRIVING
            }, function(response, status) {
                if (status === 'OK') {
                    var element = response.rows[0].elements[0];
                    callback({
                        text: element.duration.text,
                        distance: element.distance.text.replace(' km','') 
                    });
                } else {
                    callback({ text: 'Error', distance: '0' });
                }
            });
        }

        function openLandmarkModal(id) {
            var lm = landmarks.find(l => l.id === id);
            if (!lm) return;

            document.getElementById("landmarkTitle").innerText = lm.name;

            var galleryHtml = "";
            if (lm.gallery && lm.gallery.length) {
                galleryHtml = "<div class='gallery'>";
                lm.gallery.forEach(function(img) {
                    galleryHtml += `<img src="/storage/${img}" />`;
                });
                galleryHtml += "</div>";
            }

            document.getElementById("landmarkContent").innerHTML = `
                ${lm.main_image ? `<img src="/storage/${lm.main_image}" class="main-img">` : ""}
                ${galleryHtml}
                <p><b>გაჩერების დრო:</b> ${lm.travel_time ?? 0} წთ</p>
            `;

            document.getElementById('landmarkModal').style.display = 'flex';
        }

        function closeLandmarkModal() {
            document.getElementById('landmarkModal').style.display = 'none';
        }
    </script>

    <script async defer 
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_api_key') }}&callback=initMap">
    </script>

    <style>
        body { font-family: sans-serif; margin: 0; padding: 0; }
        #map { width: 100%; height: 500px; margin-bottom: 20px; }
        #route-info { padding: 10px; margin-bottom: 20px; background: #f1f1f1; }
        #route-list ul { list-style: none; padding: 0; }
        #route-list li { margin: 5px 0; }
        #route-list button { border: none; background: none; cursor: pointer; color: #007bff; }

  
        .custom-modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .custom-modal-window {
            background: #fff;
            border-radius: 10px;
            max-width: 700px;
            width: 90%;
            max-height: 90%;
            overflow-y: auto;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
        }
        .custom-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            border-bottom: 1px solid #ddd;
        }
        .custom-modal-body {
            padding: 15px;
        }
        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
        }
        .custom-modal-body .main-img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            margin-bottom: 15px;
            border-radius: 8px;
        }
        .custom-modal-body .gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .custom-modal-body .gallery img {
            width: 100px;
            border-radius: 6px;
        }
    </style>
</x-app-layout> 















<x-app-layout>
    <h2 class="text-2xl font-bold mb-4">
        {{ $cityRoute->fromCity->name }} → {{ $cityRoute->toCity->name }}
    </h2>

    <div id="map" style="width:100%; height:400px;" class="mb-6"></div>

    <div id="route-list">
        <h3 class="text-xl font-bold mb-4">მარშრუტი:</h3>
        <ul>
            <li>{{ $cityRoute->fromCity->name }}</li>
            @foreach($cityRoute->landmarks as $landmark)
                <li>
                    {{ $landmark->name }} ({{ $landmark->travel_time ?? 0 }} წთ)
                    <button class="add-landmark-btn bg-green-500 text-white px-2 py-1 rounded ml-2"
                            data-id="{{ $landmark->id }}"
                            data-name="{{ $landmark->name }}"
                            data-time="{{ $landmark->travel_time ?? 0 }}">
                        ➕
                    </button>
                </li>
            @endforeach
            <li>{{ $cityRoute->toCity->name }}</li>
        </ul>
    </div>

    <!-- არჩევის ღილაკი -->
    <div class="mt-6">
        <button id="chooseRouteBtn"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded">
            მარშრუტის არჩევა 🚗
        </button>
    </div>

    <script>
        let selectedLandmarks = [];

        // ღირსშესანიშნაობის დამატება
        document.querySelectorAll('.add-landmark-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                let id = btn.dataset.id;
                let name = btn.dataset.name;
                let time = btn.dataset.time;

                if (!selectedLandmarks.find(l => l.id === id)) {
                    selectedLandmarks.push({ id, name, time });
                    btn.innerText = "✅ დამატებულია";
                    btn.disabled = true;
                }
            });
        });

        // მარშრუტის არჩევა
        document.getElementById('chooseRouteBtn').addEventListener('click', () => {
            let route = {
                from: "{{ $cityRoute->fromCity->name }}",
                to: "{{ $cityRoute->toCity->name }}",
                landmarks: selectedLandmarks
            };

            let cart = JSON.parse(localStorage.getItem('routesCart')) || [];
            cart.push(route);
            localStorage.setItem('routesCart', JSON.stringify(cart));

            alert("მარშრუტი დაემატა კალათაში!");
            window.location.href = "{{ route('cart.show') }}";
        });
    </script>
</x-app-layout>
