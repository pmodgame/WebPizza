<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa thẻ - PMOD.PRO</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300..900;1,300..900&display=swap');
        
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #0b111e;
            background-image: 
                radial-gradient(circle at 10% 20%, #10b98115 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, #0ea5e915 0%, transparent 20%);
            min-height: 100vh;
            color: #ffffff;
        }

        .neon-glow { text-shadow: 0 0 15px rgba(0, 255, 204, 0.6); }
        .input-dark {
            background: #050b14;
            border: 1px solid #1e293b;
            color: white;
            padding: 0.85rem 1rem;
            border-radius: 0.75rem;
            width: 100%;
            transition: all 0.3s;
        }
        .input-dark:focus {
            border-color: #00ffcc;
            box-shadow: 0 0 15px rgba(0, 255, 204, 0.2);
            outline: none;
        }
        label {
            display: block;
            color: #00ffcc;
            font-weight: 800;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }
        input[type="file"]::file-selector-button {
            background: #1e293b;
            border: none;
            color: #00ffcc;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: bold;
            cursor: pointer;
            margin-right: 1rem;
        }
    </style>
</head>
<body class="selection:bg-[#00ffcc] selection:text-black py-16 px-4 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-3xl bg-[#111624] border-[1.5px] border-slate-800 rounded-[2rem] p-8 md:p-10 shadow-[0_0_40px_rgba(0,0,0,0.6)] relative z-10 transition-colors duration-500 hover:border-[#00ffcc]/30">
        
        <h1 class="text-3xl md:text-4xl font-black text-[#00ffcc] uppercase tracking-wide text-center mb-10 neon-glow">
            🛠 CẬP NHẬT THẺ
        </h1>

        @if ($errors->any())
            <div class="mb-8 p-5 bg-red-900/20 border border-red-500/50 text-red-500 rounded-xl shadow-[0_0_15px_rgba(239,68,68,0.2)]">
                <ul class="list-disc pl-5 font-bold text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('car.update', $car->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label>Tên thẻ (Make)</label>
                    <input type="text" name="make" value="{{ $car->make }}" class="input-dark mt-1" placeholder="Ví dụ: LUCK8">
                </div>
                <div>
                    <label>Thể loại (Model)</label>
                    <input type="text" name="model" value="{{ old('model', $car->model) }}" class="input-dark mt-1" placeholder="Ví dụ: Game Bài">
                </div>
            </div>

            <div>
                <label>Ngày phát hành</label>
                <input type="date" name="produced_on" value="{{ old('produced_on', $car->produced_on) }}" class="input-dark mt-1" style="color-scheme: dark;">
            </div>

            <div>
                <label>Nhà phát hành (Hãng)</label>
                <div class="flex flex-col sm:flex-row gap-3 mt-1">
                    <select name="mf_id" id="mf_id" class="input-dark flex-1">
                        @foreach($mfs as $mf)
                            <option value="{{ $mf->id }}" {{ $car->mf_id == $mf->id ? 'selected' : '' }}>
                                {{ $mf->mf_name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="button" class="bg-[#00ffcc]/10 border border-[#00ffcc] text-[#00ffcc] font-black tracking-wider uppercase text-sm px-6 py-3 rounded-xl hover:bg-[#00ffcc] hover:text-black hover:shadow-[0_0_15px_#00ffcc] transition-all whitespace-nowrap" onclick="addManufacturer()">
                        + Thêm Nhóm
                    </button>
                </div>
            </div>

            <div>
                <label>Hình ảnh (File HOẶC Link Web)</label>
                <div class="flex flex-col md:flex-row gap-3 mt-1 items-stretch md:items-center">
                    <input type="file" name="image" accept="image/*" class="input-dark flex-1 py-1 px-1 text-sm bg-transparent border-slate-700">
                    <span class="text-slate-500 font-bold px-1 text-center text-sm uppercase">Hoặc</span>
                    <input type="url" name="image_url" placeholder="VD: https://..." class="input-dark flex-1">
                </div>
                
                @if($car->image)
                    <div class="mt-5 p-3 bg-black/50 border border-slate-800 rounded-2xl inline-block text-center shadow-inner">
                        <p class="text-xs text-slate-500 font-bold uppercase mb-3 px-4">Ảnh hiện tại</p>
                        <img src="{{ filter_var($car->image, FILTER_VALIDATE_URL) ? $car->image : asset('storage/' . $car->image) }}" class="w-32 h-32 md:w-40 md:h-40 object-cover rounded-xl border border-slate-700 mx-auto shadow-xl">
                    </div>
                @endif
            </div>

            <!-- NÚT LƯU -->
            <div class="pt-8">
                <button type="submit" class="w-full bg-[#ffea00] hover:bg-yellow-300 text-black font-black text-[18px] py-4 rounded-[1.2rem] text-center transition-all duration-300 shadow-[0_4px_0_#b3a200] active:translate-y-1 active:shadow-none hover:shadow-[0_0_20px_#ffea00] uppercase tracking-widest">
                    CẬP NHẬT DỮ LIỆU
                </button>
            </div>
        </form>

        <a href="{{ route('car.index') }}" class="block text-center mt-8 text-slate-500 font-bold uppercase tracking-widest text-sm hover:text-[#00ffcc] hover:drop-shadow-[0_0_5px_#00ffcc] transition-all">
            ← Quay lại trang chủ
        </a>
    </div>

<script>
function addManufacturer() {
    const name = prompt('Nhập tên nhóm / hãng mới:');
    if (!name || name.trim() === '') return;
    
    fetch('{{ route("mfs.store_ajax") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ mf_name: name.trim() })
    })
    .then(r => r.json().then(data => ({ status: r.status, body: data })))
    .then(res => {
        if (res.status === 200 && res.body.success) {
            const select = document.getElementById('mf_id');
            const option = new Option(res.body.mf.mf_name, res.body.mf.id, true, true);
            select.add(option);
            alert('Thêm dữ liệu thành công!');
        } else {
            alert('Lỗi: ' + (res.body.message || 'Không thể thêm dữ liệu'));
        }
    })
    .catch(err => {
        console.error(err);
        alert('Đã xảy ra lỗi kết nối mạng!');
    });
}
</script>
</body>
</html>