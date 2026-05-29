<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - FoodSync Portal</title>
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="display: block;">
    <div class="auth-wrapper">
        <div class="auth-card" style="max-width: 520px;">
            <div class="auth-header">
                <div class="auth-logo">
                    <i class="fa-solid fa-wheat-awn"></i> FoodSync
                </div>
                <h2 class="auth-title">Create Account</h2>
                <p class="auth-subtitle">Register to join the FoodSync network</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger" style="padding: 10px; font-size: 13px; margin-bottom: 20px;">
                    <i class="fa-solid fa-triangle-exclamation"></i> Please fix validation errors below.
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" value="{{ old('name') }}" required autofocus>
                    @error('name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="role" class="form-label">Are you a Supplier or Buyer?</label>
                    <select id="role" name="role" class="form-control form-select" required onchange="toggleSupplierFields()">
                        <option value="buyer" {{ old('role') === 'buyer' ? 'selected' : '' }}>Buyer (Purchase food products)</option>
                        <option value="supplier" {{ old('role') === 'supplier' ? 'selected' : '' }}>Supplier (Add raw materials)</option>
                    </select>
                    @error('role')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Dynamic Supplier Fields -->
                <div id="supplier-fields" style="display: {{ old('role') === 'supplier' ? 'block' : 'none' }}; border-left: 2px solid var(--accent-supplier); padding-left: 14px; margin-bottom: 20px; animation: fadeIn 0.4s ease-out;">
                    <div class="form-group">
                        <label for="company_name" class="form-label">Company Name</label>
                        <input type="text" id="company_name" name="company_name" class="form-control" placeholder="e.g. Fresh Farms Ltd" value="{{ old('company_name') }}">
                        @error('company_name')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" id="phone" name="phone" class="form-control" placeholder="e.g. +91 98765 43210" value="{{ old('phone') }}">
                        @error('phone')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    @error('password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Create Account <i class="fa-solid fa-user-plus" style="margin-left: 8px;"></i>
                </button>
            </form>

            <div class="auth-footer">
                Already have an account? <a href="{{ route('login') }}">Sign In</a>
            </div>
        </div>
    </div>

    <script>
        function toggleSupplierFields() {
            const roleSelect = document.getElementById('role');
            const supplierSection = document.getElementById('supplier-fields');
            const companyInput = document.getElementById('company_name');

            if (roleSelect.value === 'supplier') {
                supplierSection.style.display = 'block';
                companyInput.setAttribute('required', 'required');
            } else {
                supplierSection.style.display = 'none';
                companyInput.removeAttribute('required');
            }
        }
    </script>
</body>
</html>
