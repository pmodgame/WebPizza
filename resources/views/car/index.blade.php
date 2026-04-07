<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ĐÁNH GIÁ DỊCH VỤ CHUẨN XÁC!</title>
    <!-- Fallback to Tailwind v4 CDN -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300..900;1,300..900&display=swap');
        
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #0b111e; /* Nền xanh đen siêu tối */
            background-image: 
                radial-gradient(circle at 10% 20%, #10b98115 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, #0ea5e915 0%, transparent 20%);
            min-height: 100vh;
            color: #ffffff;
        }

        /* Hiệu ứng hoa/sao chớp nháy đằng sau */
        .decor-star {
            position: absolute;
            color: #fff;
            opacity: 0.6;
            animation: twinkle 3s infinite alternate ease-in-out;
        }
        
        @keyframes twinkle {
            from { transform: scale(0.6) rotate(0deg); opacity: 0.2; }
            to { transform: scale(1.4) rotate(45deg); opacity: 0.9; }
        }

        /* Hover như hình ảnh mẫu: Mờ tối viền mảnh -> Phát sáng xanh rực rỡ */
        .neon-border-hover {
            border-color: rgba(5, 150, 105, 0.4); /* Viền tối màu mặc định */
        }
        .neon-border-hover:hover {
            border-color: #00ffcc; /* Viền sáng chói */
            box-shadow: 0 0 35px rgba(0, 255, 204, 0.35), inset 0 0 15px rgba(0, 255, 204, 0.1);
            transform: translateY(-5px);
        }

        /* Ánh sáng sau logo/ảnh xe */
        .neon-image-hover:hover {
            box-shadow: 0 0 45px rgba(0, 255, 204, 0.7);
            border-color: #00ffcc;
        }

        /* Glow Text Cyan */
        .text-glow {
            text-shadow: 0 0 15px rgba(0, 255, 204, 0.6);
        }
    </style>
</head>
<body class="relative overflow-x-hidden pb-32 selection:bg-[#00ffcc] selection:text-black">

    <!-- Các icon hoa nhỏ li ti như trong ảnh 2 -->
    <svg class="w-4 h-4 decor-star top-32 left-[10%] text-white drop-shadow-[0_0_5px_#fff]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l2.4 7.2h7.6l-6.2 4.5 2.4 7.3-6.2-4.5-6.2 4.5 2.4-7.3-6.2-4.5h7.6z"/></svg>
    <svg class="w-3 h-3 decor-star top-52 right-[15%] text-white drop-shadow-[0_0_5px_#fff]" fill="currentColor" viewBox="0 0 24 24" style="animation-delay: 1s;"><path d="M12 2l2.4 7.2h7.6l-6.2 4.5 2.4 7.3-6.2-4.5-6.2 4.5 2.4-7.3-6.2-4.5h7.6z"/></svg>
    <svg class="w-6 h-6 decor-star top-80 left-[25%] text-[#00ffcc] drop-shadow-[0_0_8px_#00ffcc]" fill="currentColor" viewBox="0 0 24 24" style="animation-delay: 2s;"><path d="M12 2l2.4 7.2h7.6l-6.2 4.5 2.4 7.3-6.2-4.5-6.2 4.5 2.4-7.3-6.2-4.5h7.6z"/></svg>
    <svg class="w-4 h-4 decor-star top-[60%] right-[30%] text-white drop-shadow-[0_0_5px_#fff]" fill="currentColor" viewBox="0 0 24 24" style="animation-delay: 0.5s;"><path d="M12 2l2.4 7.2h7.6l-6.2 4.5 2.4 7.3-6.2-4.5-6.2 4.5 2.4-7.3-6.2-4.5h7.6z"/></svg>
    <svg class="w-5 h-5 decor-star top-[40%] left-[5%] text-[#ffea00] drop-shadow-[0_0_5px_#ffea00]" fill="currentColor" viewBox="0 0 24 24" style="animation-delay: 1.5s;"><path d="M12 2l2.4 7.2h7.6l-6.2 4.5 2.4 7.3-6.2-4.5-6.2 4.5 2.4-7.3-6.2-4.5h7.6z"/></svg>

    <!-- Header y hệt gam màu PMG.COM (Xanh lá xám, nút đen) -->
    <div class="fixed top-0 left-0 w-full flex items-center justify-between px-4 lg:px-10 py-3 bg-[#0a111b] border-b border-slate-800 z-50">
        <div class="flex items-center gap-2">
            <!-- Icon con mèo giả lập -->
            <div class="w-10 h-10 bg-[#ffea00] rounded-full flex items-center justify-center font-black text-black text-xl shadow-[0_0_10px_#ffea00]">P</div>
            <div>
                <span class="text-xl font-black tracking-tighter text-[#00ffcc]">PMOD.<span class="text-white">PRO</span></span><br>
                <span class="text-[10px] text-red-500 font-bold uppercase tracking-widest shadow-red-500 drop-shadow-[0_0_4px_#ef4444]">Uy tín • Chất lượng</span>
            </div>
        </div>
        
        <div class="hidden md:flex gap-3">
            <div class="px-5 py-2.5 bg-[#00ffcc]/10 border border-[#00ffcc] text-[#00ffcc] font-bold rounded-lg cursor-pointer">Trang Chủ</div>
        </div>

        <a href="{{ route('car.create') }}" class="flex items-center gap-2 px-5 py-2.5 bg-[#00ffcc] text-black font-bold uppercase rounded-full hover:bg-white hover:shadow-[0_0_15px_#00ffcc] transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
            Thêm Xe
        </a>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 mt-36 w-full max-w-[1400px]">
        
        <!-- Tiêu đề lớn glowing chữ xanh ngọc -->
        <h1 class="text-center text-3xl md:text-[40px] font-black text-[#00ffcc] uppercase tracking-wide mb-16 text-glow" style="font-family: Arial, sans-serif; letter-spacing: 1px;">
            ĐÁNH GIÁ DỊCH VỤ CHUẨN XÁC!
        </h1>

        @if(session('success'))
            <div class="max-w-md mx-auto mb-10 p-3 bg-[#00ffcc]/20 border border-[#00ffcc]/50 text-[#00ffcc] rounded-full flex items-center justify-center gap-2 shadow-[0_0_15px_rgba(0,255,204,0.3)]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold uppercase tracking-wider text-sm">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Card Grid (cách xa nhau rộng rãi) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 lg:gap-14 gap-8">
            @forelse($cars as $item)
                
                <!-- THE CARD (Nền siêu tối, bo góc lớn giống hình 2) -->
                <div class="group relative bg-[#111624] border-[1.5px] rounded-[1.5rem] p-6 pt-10 flex flex-col items-center transition-all duration-300 neon-border-hover min-w-[280px] mx-auto w-full lg:max-w-[340px]">
                    
                    <!-- EDIT/DELETE Mini Action Buttons trên góc thẻ (Ẩn đi, hiện khi hover) -->
                    <div class="absolute top-4 right-4 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                        <a href="{{ route('car.edit', $item->id) }}" class="w-8 h-8 flex items-center justify-center bg-[#051e22] text-[#00ffcc] rounded-md hover:bg-[#00ffcc] hover:text-black transition-colors" title="Sửa">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>
                        <form action="{{ route('car.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?');">
                            @csrf @method('DELETE')
                            <button class="w-8 h-8 flex items-center justify-center bg-red-900/50 text-red-400 rounded-md hover:bg-red-500 hover:text-white transition-colors" title="Xóa">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>

                    <!-- HOT Badge màu cam (chớp chớp) -->
                    @if($loop->first || $item->id % 2 == 0)
                    <div class="absolute -top-3 left-6">
                        <span class="bg-gradient-to-r from-[#ff6a00] to-[#ffaa00] text-white text-[11px] font-black px-4 py-1.5 rounded-full shadow-[0_0_15px_#ff6a00]">
                            HOT
                        </span>
                    </div>
                    @endif

                    <!-- IMAGE LOGO BOX (Hình vuông bo góc lớn như logo app) -->
                    <div class="w-48 h-48 md:w-[200px] md:h-[200px] relative rounded-[2rem] overflow-hidden mb-6 border-2 border-slate-700 transition-all duration-300 neon-image-hover bg-black">
                        @if($item->image)
                            <img src="{{ filter_var($item->image, FILTER_VALIDATE_URL) ? $item->image : asset('storage/' . $item->image) }}" class="w-full h-full object-cover p-1 rounded-[1.8rem]">
                        @else
                            <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=400&q=80" class="w-full h-full object-cover p-1 rounded-[1.8rem] opacity-80">
                        @endif
                    </div>

                    <!-- TITLE & INFO -->
                    <h2 class="text-[#00ffcc] text-xl font-black uppercase text-center tracking-wide group-hover:text-white transition-colors duration-300 drop-shadow-[0_0_5px_#00ffcc]">
                        {{ $item->make }} {{ $item->model }}
                    </h2>
                    
                    <p class="text-emerald-500 font-bold mb-8 mt-1 text-xs uppercase tracking-widest text-center">
                        Nhà cái: <span class="text-white">{{ $item->manufacturer->mf_name }}</span>
                    </p>

                    <!-- YELLOW BUTTON (To, tròn, vàng sáng) -->
                    <!-- Kích thước button choé lên khi hover -->
                    <a href="{{ route('car.show', $item->id) }}" class="mt-auto w-full bg-[#ffea00] hover:bg-yellow-300 text-black font-black text-[17px] py-3.5 px-6 rounded-[1rem] text-center transition-all duration-300 shadow-[0_4px_0_#b3a200] active:translate-y-1 active:shadow-none hover:shadow-[0_0_20px_#ffea00] hover:scale-105">
                        Xem thêm
                    </a>
                </div>

            @empty
                <div class="col-span-full py-20 text-center flex flex-col items-center">
                    <h3 class="text-3xl font-black text-[#00ffcc] mb-4 uppercase tracking-widest text-glow">CHƯA CÓ TRÒ CHƠI NÀO</h3>
                    <p class="text-slate-400 font-medium">Bấm Thêm Xe để tạo dữ liệu nha đại ca!</p>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>