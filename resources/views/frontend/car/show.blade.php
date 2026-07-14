@extends('frontend.layout')

@section('content')
<div class="hero inner-page" style="background-image: url('{{ asset('frontend/images/hero_1_a.jpg') }}');">
    <div class="container">
        <div class="row align-items-end justify-content-center text-center">
            <div class="col-lg-7">
                <div class="intro">
                    <h1><strong>Detail Sewa</strong></h1>
                    <div class="custom-breadcrumbs"><a href="{{ url('/') }}">Beranda</a> <span class="mx-2">/</span> <strong>Detail</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="site-section bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show animate__animated animate__shakeX" role="alert">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="card shadow-lg rounded-xl p-4 mb-5 animate__animated animate__fadeInLeft">
                    <div class="row">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->nama_mobil }}" class="img-fluid rounded-lg shadow-sm">
                        </div>
                        <div class="col-md-6 d-flex flex-column justify-content-center">
                            <h4 class="mb-3 text-primary"><strong>{{ $car->nama_mobil }}</strong></h4>
                            <p class="lead mb-1"><strong>Tarif:</strong> <span class="text-success">Rp{{ number_format($car->price, 0, ',', '.') }}</span> / hari</p>
                            <p class="text-muted mb-2"><i class="fa fa-door-open"></i> Pintu: {{ $car->pintu }} | <i class="fa fa-users"></i> Penumpang: {{ $car->penumpang }}</p>
                            <p class="text-secondary">{{ $car->description }}</p>
                        </div>
                    </div>
                </div>

                <h2 class="section-heading text-center mb-5 animate__animated animate__fadeInUp animate__delay-1s"><strong>Isi Data Anda</strong></h2>
                <div class="card shadow-lg p-5 rounded-xl animate__animated animate__fadeInRight animate__delay-1s">
                    <form id="payment-form">
                        @csrf
                        <input type="hidden" name="car_id" value="{{ $car->id }}">
                        <input type="hidden" name="total_price" id="hidden_total_price">
                        <input type="hidden" name="email" value="{{ Auth::user()->email }}">

                        <div class="form-group mb-4">
                            <label for="start_date" class="font-weight-bold text-dark">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control form-control-lg rounded-pill shadow-sm" id="start_date" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="end_date" class="font-weight-bold text-dark">Tanggal Selesai</label>
                            <input type="date" name="end_date" class="form-control form-control-lg rounded-pill shadow-sm" id="end_date" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="nama" class="font-weight-bold text-dark">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control form-control-lg rounded-pill shadow-sm" id="nama" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="alamat" class="font-weight-bold text-dark">Alamat Lengkap</label>
                            <input type="text" name="address" class="form-control form-control-lg rounded-pill shadow-sm" id="alamat" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="nomer_wa" class="font-weight-bold text-dark">Nomor HP/Whatsapp</label>
                            <input type="text" name="phone" class="form-control form-control-lg rounded-pill shadow-sm" id="nomer_wa" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="email" class="font-weight-bold text-dark">Alamat Email</label>
                            <input type="text" class="form-control form-control-lg rounded-pill shadow-sm" value="{{ Auth::user()->email }}" readonly>
                        </div>

                        <div class="form-group mb-5">
                            <label class="font-weight-bold text-dark">Total Tarif</label>
                            <input type="text" id="total_price" class="form-control form-control-lg rounded-pill bg-light font-weight-bold text-primary shadow-sm" readonly>
                        </div>
                    </form>
                </div>

                <h2 class="section-heading text-center mb-5 mt-5 animate__animated animate__fadeInUp animate__delay-2s"><strong>Syarat & Ketentuan</strong></h2>
                <div class="card shadow-lg p-5 rounded-xl animate__animated animate__fadeInLeft animate__delay-2s">
                    <form id="terms-payment-form">
                        <div class="form-group mb-4">
                            <h4 class="mb-3 text-primary"><strong>Baca dengan Seksama Sebelum Melanjutkan</strong></h4>
                            <ul class="list-unstyled text-muted">
                                <li><i class="fa fa-check-circle text-success mr-2"></i> 1. Penyewa wajib memiliki SIM A yang masih berlaku.</li>
                                <li><i class="fa fa-check-circle text-success mr-2"></i> 2. Dokumen identitas (KTP/Paspor) wajib ditunjukkan saat pengambilan mobil.</li>
                                <li><i class="fa fa-check-circle text-success mr-2"></i> 3. Mobil dikembalikan dalam kondisi bersih dan bahan bakar sesuai saat pengambilan.</li>
                                <li><i class="fa fa-check-circle text-success mr-2"></i> 4. Kerusakan akibat kelalaian penyewa akan menjadi tanggung jawab penyewa.</li>
                                <li><i class="fa fa-check-circle text-success mr-2"></i> 5. Keterlambatan pengembalian mobil akan dikenakan biaya overtime.</li>
                                <li><i class="fa fa-check-circle text-success mr-2"></i> 6. Jika ada pembatalan sepihak akan dinyatakan selesai.</li>
                                <li><i class="fa fa-check-circle text-success mr-2"></i> 7. Penyewa bertanggung jawab atas semua denda lalu lintas selama masa sewa.</li>
                            </ul>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" value="" id="agreeTerms" required>
                                <label class="form-check-label" for="agreeTerms">
                                    Saya telah membaca dan menyetujui <a href="#">Syarat & Ketentuan</a> ini.
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-lg mt-3 py-3 rounded-pill shadow-lg animate__animated animate__pulse animate__infinite">Bayar Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script>
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const totalPriceInput = document.getElementById('total_price');
    const hiddenTotalPriceInput = document.getElementById('hidden_total_price');
    const dailyPrice = {{ $car->price }};
    const agreeTermsCheckbox = document.getElementById('agreeTerms');
    const paymentForm = document.getElementById('payment-form');
    const termsPaymentForm = document.getElementById('terms-payment-form');

    function calculateTotal() {
        const start = new Date(startDateInput.value);
        const end = new Date(endDateInput.value);
        if (start && end && end >= start) {
            const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24)) + 1;
            const total = days * dailyPrice;
            totalPriceInput.value = `Rp${total.toLocaleString('id-ID')}`;
            hiddenTotalPriceInput.value = total;
        } else {
            totalPriceInput.value = '';
            hiddenTotalPriceInput.value = '';
        }
    }

    // Set minimum date for start_date to today
    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0'); // Months start at 0!
    const dd = String(today.getDate()).padStart(2, '0');
    startDateInput.min = `${yyyy}-${mm}-${dd}`;

    // Update end_date min when start_date changes
    startDateInput.addEventListener('change', function() {
        endDateInput.min = startDateInput.value;
        if (new Date(endDateInput.value) < new Date(startDateInput.value)) {
            endDateInput.value = startDateInput.value;
        }
        calculateTotal();
    });

    calculateTotal();

    endDateInput.addEventListener('change', calculateTotal);

    termsPaymentForm.addEventListener('submit', function (e) {
        e.preventDefault();

        if (!agreeTermsCheckbox.checked) {
            alert("Anda harus menyetujui Syarat & Ketentuan untuk melanjutkan pembayaran.");
            return;
        }

        // Get data from the first form (payment-form)
        let formData = new FormData(paymentForm);

        fetch("{{ route('payment.process') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.snapToken) {
                window.snap.pay(data.snapToken, {
                    onSuccess: function(result) {
                        alert("✅ Pembayaran berhasil!\nSilakan cek history booking anda.");
                        console.log(result);
                        // Redirect to booking history page using the 'cek-booking' route name
                        window.location.href = "{{ route('cek-booking') }}"; // MODIFIKASI DI SINI
                    },
                    onPending: function(result) {
                        alert("⚠️ Pembayaran belum selesai. Silakan lanjutkan pembayaran.");
                        console.log(result);
                    },
                    onError: function(result) {
                        alert("❌ Pembayaran gagal. Silakan coba lagi.");
                        console.error(result);
                    },
                    onClose: function() {
                        alert("🛑 Pembayaran dibatalkan.");
                    }
                });
            } else {
                alert(data.error || "Terjadi kesalahan saat memproses pembayaran.");
            }
        })
        .catch(error => {
            console.error(error);
            alert("Terjadi kesalahan jaringan. Silakan coba lagi.");
        });
    });
</script>
@endsection