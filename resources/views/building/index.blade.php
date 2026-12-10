@extends('../layouts.app')

@section('title','ebd-w0')

@section('banner')
    <h1 class="text-center text-6xl text-red-600">Building</h1>
@endsection

@section('content')
    <div class="container mx-auto">
        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>ภาพ</th>
                        <th>Code</th>
                        <th>ชื่อไทย</th>
                        <th>ชื่ออังกฤษ</th>
                        <th>คำอธิบาย</th>
                        <th>พิกัด</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($buildings as $item)
                    <tr>
                        <td>{{ $item->image_path }}</td>
                        <td>{{ $item->code }}</td>
                        <td>{{ $item->name_th}}</td>
                        <td>{{ $item->name_en}}</td>
                        <td>{{ $item->description}}</td>
                        <td>{{ $item->latitude}} {{ $item->longitude}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection