@extends('layouts.main')
@section('content')
    <div class="card mb-5 mb-xxl-12">
        <div class="card-body pt-9 pb-0">
            <div class="card mb-6 mb-xl-9">
                <div class="card-body pt-9 pb-0">
                    <div class="d-flex flex-wrap flex-sm-nowrap mb-6">
                     <div
                            class="d-flex flex-center flex-shrink-0 bg-light rounded w-100px h-100px w-lg-150px h-lg-150px me-7 mb-4">
                            <img class="mw-150px mw-lg-145px" src="{{ asset('assets/media/svg/brand-logos/Logo_kotak.png') }}" alt="image">
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                <div class="d-flex flex-column">
                                    <div class="d-flex align-items-center mb-1">
                                        <a href="#"
                                            class="text-gray-800 text-hover-primary fs-2 fw-bolder me-3">{{ $title }}</a>
                                        <span class="badge badge-light-success me-auto">In Progress</span>
                                    </div>
                                    <div class="d-flex flex-wrap fw-bold mb-4 fs-5 text-gray-400">#1 Tool to get started
                                        with Web Apps any Kind &amp; size</div>
                                </div>
                                <div class="d-flex mb-4" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-trigger="hover" title="Click to add a user">
                                    <a href="#" class="btn btn-sm btn-primary me-3" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_new_target">Tambah Data</a>
                                    <div class="me-0">
                                        <button class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                            <i class="bi bi-three-dots fs-3"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap justify-content-start">
                                <div class="d-flex flex-wrap">
                                    <div
                                        class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="fs-4 fw-bolder">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y H:i:s') }}</div>
                                        </div>
                                        <div class="fw-bold fs-6 text-gray-400">Due Date</div>
                                    </div>
                                </div>
                                <div class="symbol-group symbol-hover mb-3">
                                    <div class="symbol symbol-35px symbol-circle" data-bs-toggle="tooltip" title=""
                                        data-bs-original-title="Alan Warden">
                                        <span class="symbol-label bg-warning text-inverse-warning fw-bolder">A</span>
                                    </div>
                                    <div class="symbol symbol-35px symbol-circle" data-bs-toggle="tooltip" title=""
                                        data-bs-original-title="Michael Eberon">
                                        <img alt="Pic" src="{{ asset('assets/media/avatars/150-12.jpg') }}">
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>
                    <table class="table table-bordered text-center align-middle">
                        <tr>
                            <th rowspan="2">Frekuensi ↓ / Dampak →</th>
                            <th colspan="5">Tingkat Dampak</th>
                        </tr>
                        <tr>
                            <th>1 <br><small>Tidak Signifikan</small></th>
                            <th>2 <br><small>Minor</small></th>
                            <th>3 <br><small>Moderat</small></th>
                            <th>4 <br><small>Signifikan</small></th>
                            <th>5 <br><small>Sangat Signifikan</small></th>
                        </tr>

                        @php
                            $likelihood = [
                                5 => 'Hampir pasti terjadi',
                                4 => 'Sering terjadi',
                                3 => 'Kadang terjadi',
                                2 => 'Jarang terjadi',
                                1 => 'Hampir tidak terjadi',
                            ];
                            
                        @endphp

                        @for ($i = 5; $i >= 1; $i--)
                            <tr>
                                <th>
                                    {{ $i }} <br>
                                    <small>{{ $likelihood[$i] }}</small>
                                </th>

                                @for ($j = 1; $j <= 5; $j++)
                                    @php
                                        $score = $i * $j;

                                        // Mapping warna seperti matriks risiko
                                        if ($score <= 2) {
                                            $color = '#00bcd4'; // biru (rendah)
                                        } elseif ($score <= 4) {
                                            $color = '#4caf50'; // hijau
                                        } elseif ($score <= 9) {
                                            $color = '#ffeb3b'; // kuning
                                        } elseif ($score <= 15) {
                                            $color = '#ff9800'; // orange
                                        } else {
                                            $color = '#f44336'; // merah (tinggi)
                                        }
                                    @endphp

                                    <td style="background-color: {{ $color }}; font-weight:bold;">
                                        {{ $matrix[$i][$j] }}
                                    </td>
                                @endfor
                            </tr>
                        @endfor
                    </table>
                </div>
            </div>
            @include('hiradc.modal_add')
        </div>
    </div>
    <div class="row gy-5 g-xl-8">
        <div class="col-xl-12">
            <div class="card card-xl-stretch mb-5 mb-xl-8">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bolder fs-3 mb-1">Members Statistics</span>
                    </h3>
                </div>
                <div class="card-body">
                    @include('components.partials.table.showentrysearch')
                    <div class="table-responsive">
                        <table id="kt_customers_table"
                            class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                            <thead>
                                <tr class="fw-bolder text-muted">
                                    <th class="w-25px">
                                        <div class="form-check form-check-sm form-check-custom form-check-solid">
                                            <input class="form-check-input" type="checkbox" value="1"
                                                data-kt-check="true" data-kt-check-target=".widget-9-check" />
                                        </div>
                                    </th>
                                    <th class="min-w-20px">No</th>
                                    <th class="min-w-150px">Unit</th>
                                    <th class="min-w-120px">Detail Aktifitas</th>
                                    <th class="min-w-120px">Detail Bahaya</th>
                                    <th class="min-w-100px text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                               @foreach ($data as $item)
                                    <tr>
                                        <td>
                                            <div class="form-check form-check-sm form-check-custom form-check-solid">
                                                <input class="form-check-input widget-9-check" type="checkbox"
                                                    value="1" />
                                            </div>
                                        </td>
                                        <td>{{ $no++ }}</td>
                                        <td>
                                            <div class="card mb-2 mb-xxl-6">
                                                <div class="card-body pb-0">
                                                    <div class="d-flex align-items-center mb-3">
                                                        <div class="d-flex align-items-center flex-grow-1">
                                                            <div class="symbol symbol-45px me-5">
                                                                <img src="{{ asset('assets/media/svg/brand-logos/tvit.svg') }}"
                                                                    alt="" />
                                                            </div>
                                                            <div class="d-flex flex-column">
                                                                <a href="#"
                                                                    class="text-gray-900 text-hover-primary fs-6 fw-bolder">{{ $item->unit->nama_unit ?? '-' }}</a>
                                                                <span class="text-gray-400 fw-bold">Status:
                                                                    @if ($item->status == 'draft')
                                                                        <span class="badge badge-light-success">{{ $item->status }}</span>
                                                                    @elseif ($item->status == 'submitted')
                                                                        <span class="badge badge-light-warning">{{ $item->status }}</span>
                                                                         @elseif ($item->status == 'rejected')
                                                                        <span class="badge badge-light-danger">{{ $item->status }}</span>
                                                                    @endif
                                                                
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mb-1">
                                                        <div class="text-gray-800 fs-8 mb-2">ID : {{ $item->id }} </div>
                                                    </div>
                                                    <div class="d-flex align-items-center mb-5">
                                                        <a href="#"
                                                            class="text-gray-800 fw-bolder text-hover-primary px-4 py-2 me-4">
                                                            <!--end::Svg Icon-->Score: 
                                                                <span class="badge badge-light-success">{{ $item->score }}</span>
                                                        </a>
                                                        <a href="#"
                                                            class="text-gray-800 fw-bolder text-hover-primary px-4 py-2 me-4">
                                                            Peringkat :
                                                            <span
                                                            class="badge bg-{{ $item->peringkat == 'High' ? 'danger' : ($item->peringkat == 'Medium' ? 'warning' : 'success') }}">
                                                            {{ $item->peringkat }}
                                                        </span>
                                                        </a>

                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex">
                                                <div class="d-flex flex-column">
                                                    <span class="text-gray-800 fs-7 fw-normal pt-1">Aktivitas:
                                                        #&nbsp;{{ $item->aktivitas ?? 'N/A' }}
                                                    </span>
                                                    <span class="text-gray-800 fs-7 fw-normal pt-1">Bahaya:
                                                        #&nbsp;{{ $item->bahaya ?? 'N/A' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                         <td>
                                            <div class="d-flex">
                                                    <div class="d-flex flex-column">
                                                    <span class="text-gray-800 fs-7 fw-normal pt-1">Pengendalian:
                                                        #&nbsp;{{ $item->pengendalian ?? 'N/A' }}
                                                    </span>
                                                    <span class="text-gray-800 fs-7 fw-normal pt-1">Kemungkinan:
                                                        #&nbsp;{{ $item->kemungkinan ?? 'N/A' }}
                                                    </span>
                                                    <span class="text-gray-800 fs-7 fw-normal pt-1">Keparahan:
                                                        #&nbsp;{{ $item->keparahan ?? 'N/A' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                          <td>
                                            <div class="d-flex justify-content-end flex-shrink-0">
                                                        @if ($item->status == 'draft')
                                                            <a href="{{ route('hiradc.submit', $item->id) }}"
                                                                class="btn btn-sm btn-info">Submit</a>
                                                        @elseif($item->status == 'submitted')
                                                            <a href="{{ route('hiradc.approve', $item->id) }}"
                                                                class="btn btn-sm btn-success">Approve</a>
                                                            <a href="{{ route('hiradc.reject', $item->id) }}"
                                                                class="btn btn-sm btn-danger">Reject</a>
                                                                @elseif($item->status == 'rejected')
                                                            <span class="badge badge-light-danger">Rejected</span>
                                                        @endif
                                            </div>
                                                    </td>
                                        {{-- <td>
                                            <div class="d-flex justify-content-end flex-shrink-0">
                                                @if ($item->status == 'draft')
                                                <a href="{{ route('hiradc.submit', $item->id) }}"
                                                    class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1"
                                                    data-bs-toggle="modal" data-bs-target="#kt_modal_create_account">
                                                    <span class="svg-icon svg-icon-3">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none">
                                                            <path
                                                                d="M17.5 11H6.5C4 11 2 9 2 6.5C2 4 4 2 6.5 2H17.5C20 2 22 4 22 6.5C22 9 20 11 17.5 11ZM15 6.5C15 7.9 16.1 9 17.5 9C18.9 9 20 7.9 20 6.5C20 5.1 18.9 4 17.5 4C16.1 4 15 5.1 15 6.5Z"
                                                                fill="black" />
                                                            <path opacity="0.3"
                                                                d="M17.5 22H6.5C4 22 2 20 2 17.5C2 15 4 13 6.5 13H17.5C20 13 22 15 22 17.5C22 20 20 22 17.5 22ZM4 17.5C4 18.9 5.1 20 6.5 20C7.9 20 9 18.9 9 17.5C9 16.1 7.9 15 6.5 15C5.1 15 4 16.1 4 17.5Z"
                                                                fill="black" />
                                                        </svg>
                                                    </span>
                                                </a>
                                                @elseif($item->status == 'submitted')
                                                <a href="{{ route('hiradc.approve', $item->id) }}"
                                                    class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#kt_modal_edit_user_{{ $item->id }}">
                                                    <span class="svg-icon svg-icon-3">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none">
                                                            <path opacity="0.3"
                                                                d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z"
                                                                fill="black" />
                                                            <path
                                                                d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z"
                                                                fill="black" />
                                                        </svg>
                                                    </span>
                                                </a>
                                                    <a href="{{ route('hiradc.reject', $item->id) }}"
                                                        class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm">
                                                        <span class="svg-icon svg-icon-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                height="24" viewBox="0 0 24 24" fill="none">

                                                                <path
                                                                    d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z"
                                                                    fill="black" />

                                                                <path opacity="0.5"
                                                                    d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z"
                                                                    fill="black" />

                                                                <path opacity="0.5"
                                                                    d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z"
                                                                    fill="black" />
                                                            </svg>
                                                        </span>
                                                    </a>
                                                    @endif
                                            </div>
                                        </td> --}}
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{-- @include('employee.modal_edit') --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- @include('components.partials.calender') --}}
@endsection
