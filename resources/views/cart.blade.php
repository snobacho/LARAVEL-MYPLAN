<x-app-layout>
    <h2 class="text-2xl font-bold mb-6">ჩემი კალათა 🚗</h2>

    <div id="cartContainer"></div>

    <script>
        function renderCart() {
            let cart = JSON.parse(localStorage.getItem('routesCart')) || [];
            let container = document.getElementById('cartContainer');

            if (cart.length === 0) {
                container.innerHTML = "<p class='text-gray-600'>კალათა ცარიელია</p>";
                return;
            }

            let html = "";
            cart.forEach((route, index) => {
                html += `
                    <div class="bg-white shadow-md rounded-lg p-4 mb-4">
                        <h3 class="text-lg font-bold mb-2">${route.from} → ${route.to}</h3>
                        <ul class="list-disc pl-5">
                            ${route.landmarks.map(l => `<li>${l.name} (${l.time} წთ)</li>`).join('')}
                        </ul>
                        <button onclick="removeRoute(${index})"
                                class="mt-3 bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                            წაშლა
                        </button>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        function removeRoute(index) {
            let cart = JSON.parse(localStorage.getItem('routesCart')) || [];
            cart.splice(index, 1);
            localStorage.setItem('routesCart', JSON.stringify(cart));
            renderCart();
        }

        // თავიდან ჩატვირთვა
        renderCart();
    </script>
</x-app-layout>
