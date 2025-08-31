<x-app-layout>
    <h2 class="text-2xl font-bold mb-4">ჩემი შეკვეთები</h2>

    @if($orders->count())
        <table class="w-full border" cellpadding="8" cellspacing="0" border="1">
            <thead>
                <tr style="background:#f0f0f0; text-align:left;">
                    <th>ID</th>
                    <th>სტატუსი</th>
                    <th>თარიღი</th>
                    <th>პროდუქტები</th>
                    <th>ქმედება</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>
                            @if($order->status === 'pending')
                                მოლოდინში
                            @elseif($order->status === 'completed')
                                დასრულებული
                            @else
                                გაუქმებული
                            @endif
                        </td>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <ul>
                                @foreach($order->items as $item)
                                    <li>{{ $item['name'] ?? 'პროდუქტი' }} ({{ $item['qty'] ?? 1 }} ც)</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <a href="{{ route('orders.show', $order->id) }}">
                                დეტალები
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>შეკვეთები ჯერ არ გაქვთ</p>
    @endif
</x-app-layout>
