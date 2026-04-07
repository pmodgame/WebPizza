<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Manager - Chi tiết xe</title>
    <!-- Fallback to Tailwind v4 CDN -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap');
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #0b1221;
        }
    </style>
</head>
<body class="text-slate-200 min-h-screen relative overflow-x-hidden selection:bg-cyan-500 selection:text-white p-6 md:p-12">

    <!-- Decorative background elements (Optimized for performance) -->
    <div class="fixed inset-0 pointer-events-none z-[-1]" style="background: radial-gradient(circle at 0% 0%, rgba(8, 145, 178, 0.15) 0%, transparent 40%), radial-gradient(circle at 100% 100%, rgba(37, 99, 235, 0.15) 0%, transparent 40%);"></div>

    <div class="max-w-5xl mx-auto relative z-10">
        
        <a href="{{ route('car.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-cyan-400 transition-colors mb-8 group font-medium">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Quay lại Showroom
        </a>

        <div class="bg-slate-800 border border-slate-700/60 rounded-[2rem] overflow-hidden shadow-2xl flex flex-col md:flex-row animate-[slideIn_0.6s_ease-out]">
            
            <!-- Image Section -->
            <div class="md:w-1/2 relative min-h-[300px] md:min-h-[500px] bg-slate-900 overflow-hidden group">
                @if($car->image)
                    <img src="{{ filter_var($car->image, FILTER_VALIDATE_URL) ? $car->image : asset('storage/' . $car->image) }}" alt="{{ $car->make }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                @else
                    <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=1200&q=80" alt="Placeholder" class="absolute inset-0 w-full h-full object-cover opacity-70 transition-transform duration-1000 group-hover:scale-110">
                @endif
                
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent md:bg-gradient-to-r"></div>
            </div>

            <!-- Content Section -->
            <div class="md:w-1/2 p-8 md:p-14 flex flex-col justify-center relative">
                <div class="absolute top-8 right-8 text-slate-600">
                    <svg class="w-24 h-24 opacity-20" fill="currentColor" viewBox="0 0 24 24"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9l-4.5-1.1V8c0-1.1-.9-2-2-2H8c-1.1 0-2 .9-2 2v2l-3.5 1.1C1.7 11.3 1 12.1 1 13v3c0 .6.4 1 1 1h2c0 1.7 1.3 3 3 3s3-1.3 3-3h4c0 1.7 1.3 3 3 3s3-1.3 3-3zm-12 1c-.6 0-1-.4-1-1s.4-1 1-1 1 .4 1 1-.4 1-1 1zm10 0c-.6 0-1-.4-1-1s.4-1 1-1 1 .4 1 1-.4 1-1 1z" /></svg>
                </div>

                <div class="inline-block px-4 py-1.5 bg-cyan-500/10 text-cyan-400 rounded-full text-sm font-bold tracking-wider mb-6 border border-cyan-500/20 w-max shadow-[0_0_15px_rgba(34,211,238,0.15)]">
                    #{{ str_pad($car->id, 4, '0', STR_PAD_LEFT) }}
                </div>
                
                <h1 class="text-5xl font-bold text-white mb-2 tracking-tight">{{ $car->make }}</h1>
                <h2 class="text-3xl text-cyan-400/80 font-light mb-10">{{ $car->model }}</h2>

                <div class="space-y-6">
                    <div class="group flex items-center justify-between p-4 bg-slate-700/20 rounded-2xl hover:bg-slate-700/40 transition-colors border border-transparent hover:border-slate-600/50">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-blue-500/20 rounded-xl text-blue-400 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <span class="text-slate-400 font-medium">Hãng sản xuất</span>
                        </div>
                        <span class="font-bold text-white text-lg">{{ $car->manufacturer->mf_name }}</span>
                    </div>

                    <div class="group flex items-center justify-between p-4 bg-slate-700/20 rounded-2xl hover:bg-slate-700/40 transition-colors border border-transparent hover:border-slate-600/50">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-emerald-500/20 rounded-xl text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <span class="text-slate-400 font-medium">Ngày sản xuất</span>
                        </div>
                        <span class="font-bold text-white text-lg">{{ date('d/m/Y', strtotime($car->produced_on)) }}</span>
                    </div>
                </div>

                <div class="mt-12 flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('car.edit', $car->id) }}" class="flex-1 flex justify-center items-center gap-2 py-4 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white rounded-xl font-bold shadow-[0_10px_20px_rgba(34,211,238,0.2)] hover:-translate-y-1 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        Sửa thông tin
                    </a>
                    
                    <form action="{{ route('car.destroy', $car->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Bạn có chắc chắn muốn xóa chiếc xe này khỏi hệ thống?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full flex justify-center items-center gap-2 py-4 bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white border border-red-500/50 rounded-xl font-bold hover:shadow-[0_10px_20px_rgba(239,68,68,0.2)] hover:-translate-y-1 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Xóa xe
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>