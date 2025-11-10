@extends('layout.appAdmin')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

  <div class="row">
    <div class="col-12">
      <!-- Full Width Card with Background Image -->
      <div class="card border-0 shadow-lg overflow-hidden position-relative" style="border-radius: 20px; min-height: 500px;">

        <!-- Background Image with Dark Overlay -->
        <div class="position-absolute w-100 h-100" style="top: 0; left: 0; z-index: 0;">
          <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=1400"
               alt="Team Meeting"
               class="w-100 h-100"
               style="object-fit: cover;">
        </div>

        <!-- Dark Overlay Gradient -->
        <div class="position-absolute w-100 h-100" style="top: 0; left: 0; background: linear-gradient(135deg, rgba(30, 41, 59, 0.92), rgba(51, 65, 85, 0.88)); z-index: 1;"></div>

        <!-- Content Container -->
        <div class="card-body position-relative py-5 px-4 px-md-5" style="z-index: 2;">
          <div class="row align-items-center">

            <!-- Left Column - Text Content -->
            <div class="col-lg-6 mb-4 mb-lg-0">
              <div class="pe-lg-4">
                <h1 class="fw-bold text-white mb-4" style="font-size: 2.5rem; line-height: 1.3;">
                  Mulai Transformasi Digital Anda Hari Ini
                </h1>

                <!-- Divider Line -->
                <div class="mb-4" style="width: 80px; height: 3px; background: linear-gradient(90deg, #3B82F6, #10B981);"></div>

                <p class="text-white mb-0" style="font-size: 1rem; line-height: 1.8; opacity: 0.95;">
                  Punya ide? Proyek baru? Atau hanya ingin tahu bagaimana kami dapat membantu bisnis Anda berkembang? Isi formulir di samping, dan tim ahli kami akan segera menghubungi Anda untuk mendiskusikan visi Anda.
                </p>
              </div>
            </div>

            <!-- Right Column - Form Card -->
            <div class="col-lg-6">
              <div class="card border-0 shadow-sm" style="border-radius: 16px; background: rgba(255, 255, 255, 0.98);">
                <div class="card-body p-4 p-md-4">
                  <h4 class="fw-bold mb-4 text-center" style="color: #1a1a1a; font-size: 1.5rem;">
                    Ceritakan Tentang Proyek Anda
                  </h4>

                  @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                      <i class="bx bx-check-circle me-2"></i>
                      {{ session('success') }}
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                  @endif

                  @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                      <i class="bx bx-error me-2"></i>
                      <ul class="mb-0">
                        @foreach($errors->all() as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                      </ul>
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                  @endif

                  <form action="{{ route('admin.getstarted.submit') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                      <!-- Nama Proyek -->
                      <div class="col-md-6">
                        <input type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Nama Proyek"
                               required
                               style="border-radius: 8px; border-color: #cbd5e1; padding: 12px 16px; background-color: rgba(248, 250, 252, 0.8);">
                        @error('name')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>

                      <!-- Alamat Email -->
                      <div class="col-md-6">
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Alamat Email"
                               required
                               style="border-radius: 8px; border-color: #cbd5e1; padding: 12px 16px; background-color: rgba(248, 250, 252, 0.8);">
                        @error('email')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>

                      <!-- Nama Perusahaan -->
                      <div class="col-12">
                        <input type="text"
                               class="form-control"
                               id="company"
                               name="company"
                               value="{{ old('company') }}"
                               placeholder="Nama Perusahaan (Opsional)"
                               style="border-radius: 8px; border-color: #cbd5e1; padding: 12px 16px; background-color: rgba(248, 250, 252, 0.8);">
                      </div>

                      <!-- Detail Proyek -->
                      <div class="col-12">
                        <textarea class="form-control @error('project_details') is-invalid @enderror"
                                  id="project_details"
                                  name="project_details"
                                  rows="4"
                                  placeholder="Detail Proyek"
                                  required
                                  style="border-radius: 8px; border-color: #cbd5e1; padding: 12px 16px; resize: vertical; background-color: rgba(248, 250, 252, 0.8);">{{ old('project_details') }}</textarea>
                        @error('project_details')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>

                      <!-- Submit Button -->
                      <div class="col-12">
                        <button type="submit"
                                class="btn btn-lg w-100 text-white fw-semibold py-3 shadow"
                                style="background: linear-gradient(135deg, #1e40af, #3B82F6); border: none; border-radius: 8px; font-size: 1rem;">
                          Kirim Permintaan
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<style>
/* Form Control Styling */
.form-control {
  transition: all 0.3s ease;
  font-size: 0.95rem;
}

.form-control:focus {
  border-color: #3B82F6;
  box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
  background-color: #ffffff !important;
}

.form-control::placeholder {
  color: #94a3b8;
  opacity: 1;
}

/* Button Hover Effect */
button[type="submit"] {
  transition: all 0.3s ease;
}

button[type="submit"]:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 30px rgba(59, 130, 246, 0.35) !important;
}

button[type="submit"]:active {
  transform: translateY(0);
}

/* Card Styling */
.card {
  transition: all 0.3s ease;
}

/* Responsive Typography */
@media (max-width: 991px) {
  h1 {
    font-size: 2rem !important;
  }

  h4 {
    font-size: 1.3rem !important;
  }

  .card-body {
    padding: 2rem !important;
  }
}

@media (max-width: 576px) {
  h1 {
    font-size: 1.75rem !important;
  }

  h4 {
    font-size: 1.2rem !important;
  }

  .form-control {
    font-size: 0.9rem;
  }

  button[type="submit"] {
    font-size: 0.95rem !important;
  }
}

/* Animation for form card */
@keyframes slideInRight {
  from {
    opacity: 0;
    transform: translateX(30px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

.col-lg-6:last-child .card {
  animation: slideInRight 0.6s ease-out;
}

/* Animation for text content */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.col-lg-6:first-child > div {
  animation: fadeInUp 0.6s ease-out;
}
</style>

@endsection