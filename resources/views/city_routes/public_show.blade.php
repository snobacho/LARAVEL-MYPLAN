<x-app-layout>
    <h2 class="text-2xl font-bold mb-4">
        {{ $cityRoute->fromCity->name }} → {{ $cityRoute->toCity->name }}
    </h2>

    <!-- რუკა -->
    <div id="map" style="width:100%; height:500px;" class="mb-6"></div>

    <!-- ინფორმაცია -->
    <div id="route-info" class="bg-gray-100 p-4 rounded mb-6"></div>

    <h3 class="text-xl font-semibold mb-2">ღირსშესანიშნაობები</h3>
    <ul>
        @foreach($coordinates as $index => $point)
            @if($index > 0 && $index < count($coordinates)-1)
                @php
                    $landmark = $cityRoute->landmarks[$index-1] ?? null;
                @endphp
                <li class="mb-2 flex gap-2 items-center">
                    {{ $point['name'] }} (⏱ {{ $landmark->travel_time ?? 0 }} წთ)

                    <button style="color: black;" class="toggle-waypoint bg-green-500 text-white px-2 py-1 rounded"
                            data-lat="{{ $point['lat'] }}"
                            data-lng="{{ $point['lng'] }}"
                            data-name="{{ $point['name'] }}"
                            data-time="{{ $landmark->travel_time ?? 0 }}">
                        ➕ დამატება
                    </button>

                    <button style="color: black;" class="view-landmark bg-blue-500 text-white px-2 py-1 rounded"
                            data-name="{{ $landmark->name ?? $point['name'] }}"
                            data-description="{{ $landmark->description ?? '' }}"
                            data-image="{{ $landmark->image ?? '' }}"
                            data-gallery='@json($landmark->gallery ?? [])'>
                        👁️ ნახვა
                    </button>
                </li>
            @endif
        @endforeach
    </ul>

    <div class="mt-6">
        <button id="chooseRouteBtn" style="background-color: blue; color: white; padding: 20px; margin-bottom: 100px;"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded">
            მარშრუტის არჩევა 🚗
        </button>
    </div>

    <!-- Landmark Popup -->
    <div id="landmarkPopup" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded max-w-2xl w-full relative">
            <button id="closePopup" class="absolute top-2 right-2 text-black">✖</button>
            <h3 id="popupTitle" class="text-xl font-bold mb-2"></h3>
            <p id="popupDesc" class="mb-4"></p>
            <img id="popupImage" src="" class="mb-4 max-h-64 w-full object-cover rounded hidden" alt="">
            <div id="popupGallery" class="grid grid-cols-3 gap-2"></div>
        </div>
    </div>

    <script>
        let map, directionsService, directionsRenderer;
        let origin = { lat: {{ $coordinates[0]['lat'] }}, lng: {{ $coordinates[0]['lng'] }} };
        let destination = { lat: {{ $coordinates[count($coordinates)-1]['lat'] }}, lng: {{ $coordinates[count($coordinates)-1]['lng'] }} };
        let waypoints = [];
        let selectedLandmarks = [];

        function initMap() {
            map = new google.maps.Map(document.getElementById("map"), {
                zoom: 7,
                center: origin
            });
            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer({ map: map });

            calculateRoute();
        }

        function calculateRoute() {
            directionsService.route({
                origin: origin,
                destination: destination,
                waypoints: waypoints,
                optimizeWaypoints: true,
                travelMode: google.maps.TravelMode.DRIVING
            }, function(response, status) {
                if (status === 'OK') {
                    directionsRenderer.setDirections(response);

                    let route = response.routes[0];
                    let totalDistance = 0;
                    let totalDuration = 0;

                    route.legs.forEach(leg => {
                        totalDistance += leg.distance.value;
                        totalDuration += leg.duration.value;
                    });

                    let km = (totalDistance / 1000).toFixed(1);

                    let extraStopMinutes = 0;
                    selectedLandmarks.forEach(lm => extraStopMinutes += parseInt(lm.time || 0));
                    let extraStopSeconds = extraStopMinutes * 60;

                    let forwardHours = Math.floor((totalDuration + extraStopSeconds) / 3600);
                    let forwardMinutes = Math.floor(((totalDuration + extraStopSeconds) % 3600) / 60);

                    getReturnDistance(origin, destination, function(backData) {
                        let backKm = (backData.distance / 1000).toFixed(1);
                        let backHours = Math.floor(backData.duration / 3600);
                        let backMinutes = Math.floor((backData.duration % 3600) / 60);

                        let fullKm = (parseFloat(km) + parseFloat(backKm)).toFixed(1);
                        let fullDuration = totalDuration + extraStopSeconds + backData.duration;
                        let totalHours = Math.floor(fullDuration / 3600);
                        let totalMinutes = Math.floor((fullDuration % 3600) / 60);

                        document.getElementById("route-info").innerHTML = `
                            <b>წინ მანძილი:</b> ${km} კმ<br>
                            <b>წინ დრო (ღირსშესანიშნაობებით):</b> ${forwardHours} სთ ${forwardMinutes} წთ<br>
                            <b>ღირსშესანიშნაობების გაჩერების დრო:</b> ${extraStopMinutes} წთ<br>
                            <b>უკან მანძილი:</b> ${backKm} კმ<br>
                            <b>უკან დრო:</b> ${backHours} სთ ${backMinutes} წთ<br>
                            <hr>
                            <b>ჯამური მანძილი:</b> ${fullKm} კმ (წინ + უკან)<br>
                            <b>ჯამური დრო:</b> ${totalHours} სთ ${totalMinutes} წთ
                        `;
                    });
                }
            });
        }

        function getReturnDistance(origin, destination, callback) {
            let service = new google.maps.DistanceMatrixService();
            service.getDistanceMatrix({
                origins: [destination],
                destinations: [origin],
                travelMode: google.maps.TravelMode.DRIVING
            }, function(response, status) {
                if (status === 'OK') {
                    let element = response.rows[0].elements[0];
                    callback({
                        distance: element.distance.value,
                        duration: element.duration.value
                    });
                } else {
                    callback({ distance: 0, duration: 0 });
                }
            });
        }

        document.querySelectorAll('.toggle-waypoint').forEach(btn => {
            btn.addEventListener('click', function() {
                let lat = parseFloat(this.dataset.lat);
                let lng = parseFloat(this.dataset.lng);
                let name = this.dataset.name;
                let time = parseInt(this.dataset.time);

                let index = selectedLandmarks.findIndex(lm => lm.lat === lat && lm.lng === lng);

                if (index === -1) {
                    waypoints.push({ location: { lat, lng }, stopover: true });
                    selectedLandmarks.push({ name, lat, lng, time });
                    this.innerText = "❌ წაშლა";
                    this.classList.remove("bg-green-500");
                    this.classList.add("bg-red-500");
                } else {
                    waypoints.splice(index, 1);
                    selectedLandmarks.splice(index, 1);
                    this.innerText = "➕ დამატება";
                    this.classList.remove("bg-red-500");
                    this.classList.add("bg-green-500");
                }

                calculateRoute();
            });
        });

        // Popup
        document.querySelectorAll('.view-landmark').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('popupTitle').innerText = this.dataset.name;
                document.getElementById('popupDesc').innerText = this.dataset.description;

                if (this.dataset.image) {
                    document.getElementById('popupImage').src = this.dataset.image;
                    document.getElementById('popupImage').classList.remove('hidden');
                } else {
                    document.getElementById('popupImage').classList.add('hidden');
                }

                let galleryContainer = document.getElementById('popupGallery');
                galleryContainer.innerHTML = '';
                let gallery = [];
                try { gallery = JSON.parse(this.dataset.gallery); } catch(e) {}
                gallery.forEach(img => {
                    let el = document.createElement('img');
                    el.src = img;
                    el.className = "w-full h-24 object-cover rounded";
                    galleryContainer.appendChild(el);
                });

                document.getElementById('landmarkPopup').classList.remove('hidden');
            });
        });

        document.getElementById('closePopup').addEventListener('click', () => {
            document.getElementById('landmarkPopup').classList.add('hidden');
        });

        // Route Choose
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

    <script async defer 
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_api_key') }}&callback=initMap">
    </script>
</x-app-layout>
