<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pegawai</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="max-w-4xl mx-auto py-12 px-6">
        <div class="bg-white shadow-xl rounded-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-indigo-600 p-6 flex items-center space-x-4">
                <img src="{{ $photo }}" alt="Foto Pegawai" class="w-20 h-20 rounded-full border-4 border-white shadow">
                <div>
                    <h1 class="text-2xl font-bold text-white">{{ $employee_name }}</h1>
                    <p class="text-indigo-100">{{ $position }}</p>
                </div>
            </div>

            <!-- Body -->
            <div class="p-8 grid grid-cols-1 sm:grid-cols-2 gap-6 text-gray-700">
                <div>
                    <h2 class="font-semibold text-gray-600 mb-2 flex items-center">
                        <i data-lucide="user" class="w-4 h-4 mr-2"></i> Identitas
                    </h2>
                    <p><span class="font-medium">Usia:</span> {{ $age }} tahun</p>
                    <p><span class="font-medium">Tanggal Bergabung:</span> {{ \Carbon\Carbon::parse($join_date)->translatedFormat('d F Y') }}</p>
                </div>

                <div>
                    <h2 class="font-semibold text-gray-600 mb-2 flex items-center">
                        <i data-lucide="briefcase" class="w-4 h-4 mr-2"></i> Karir
                    </h2>
                    <p><span class="font-medium">Lama Bekerja:</span> {{ number_format($working_duration, 0, '', '') }} hari</p>
                    <p><span class="font-medium">Gaji Bulanan:</span> Rp {{ number_format($salary, 0, ',', '.') }}</p>
                </div>

                <div class="sm:col-span-2">
                    <h2 class="font-semibold text-gray-600 mb-2 flex items-center">
                        <i data-lucide="star" class="w-4 h-4 mr-2"></i> Keahlian
                    </h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($skills as $skill)
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm font-medium">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <h2 class="font-semibold text-gray-600 mb-2 flex items-center">
                        <i data-lucide="target" class="w-4 h-4 mr-2"></i> Cita-cita Karir
                    </h2>
                    <p class="text-lg text-gray-800">{{ $career_goal }}</p>
                </div>

                <div class="sm:col-span-2">
                    <h2 class="font-semibold text-gray-600 mb-2 flex items-center">
                        <i data-lucide="award" class="w-4 h-4 mr-2"></i> Status
                    </h2>
                    <div class="p-4 rounded-lg border
                        {{ $working_duration < 730
                            ? 'bg-yellow-50 text-yellow-800 border-yellow-300'
                            : 'bg-green-50 text-green-800 border-green-300' }}">
                        {{ $status }}
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-8 py-4 flex justify-end">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    Lihat Detail
                </button>
            </div>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>
