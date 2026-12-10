<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shuttle Vehicle - รายวิชา GIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-center text-red-600 mb-6">Shuttle Vehicle</h1>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full text-center border-collapse">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="py-3 px-4 font-semibold">ชื่อเรียกรถ (Code)</th>
                        <th class="py-3 px-4 font-semibold">จำนวนที่นั่ง (Size)</th>
                        <th class="py-3 px-4 font-semibold">สถานะ (Status)</th>
                        <th class="py-3 px-4 font-semibold">พิกัด (Lat, Long)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($vehicles as $vehicle)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 font-medium">{{ $vehicle->code }}</td>
                        <td class="py-3 px-4">{{ $vehicle->size }} ที่นั่ง</td>
                        <td class="py-3 px-4">
                            @if($vehicle->active_status == 'running')
                                <span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">running</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold text-yellow-700 bg-yellow-100 rounded-full">hold</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-600">
                            {{ $vehicle->current_lat }}, {{ $vehicle->current_long }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>