@extends('layouts.app')

@section('content')

<style>
/* ===== Official Clean UI ===== */

.page-wrapper{
    max-width: 900px;
    margin: 40px auto;
    background: #ffffff;
    padding: 35px 40px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    font-family: 'Segoe UI', system-ui, sans-serif;
}

.page-title{
    font-size: 22px;
    font-weight: 600;
    color: #111827;
    margin-bottom: 25px;
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 12px;
}

.form-grid{
    display: grid;
    grid-template-columns: repeat(2,1fr);
    gap: 18px;
}

.form-group{
    display: flex;
    flex-direction: column;
}

.form-group.full{
    grid-column: 1 / 3;
}

.form-group label{
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
}

.form-group input,
.form-group select{
    padding: 11px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
    background: #ffffff;
    color: #111827;
    transition: all 0.2s ease;
}

/* Hover */
.form-group input:hover,
.form-group select:hover{
    border-color: #9ca3af;
}

/* Focus */
.form-group input:focus,
.form-group select:focus{
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
}

/* Button */
.form-actions{
    margin-top: 25px;
    display: flex;
    justify-content: flex-end;
}

.submit-btn{
    background: #2563eb;
    color: #ffffff;
    border: none;
    padding: 10px 26px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.submit-btn:hover{
    background: #1d4ed8;
}

.submit-btn:active{
    transform: scale(0.98);
}

/* Responsive */
@media(max-width:768px){
    .form-grid{
        grid-template-columns: 1fr;
    }
    .form-group.full{
        grid-column: 1 / 2;
    }
}
</style>

<div class="page-wrapper">

    <div class="page-title">Add Student</div>

    <form method="POST" action="{{ route('students.store') }}">
        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>Full Name</label>
                <input name="name">
            </div>

            <div class="form-group">
                <label>Father Name</label>
                <input name="father_name">
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input name="phone">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input name="email">
            </div>

            <div class="form-group full">
                <label>Address</label>
                <input name="address">
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender">
                    <option value="">Select</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob">
            </div>

            <div class="form-group">
                <label>Tazkira Number</label>
                <input name="tazkira">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

        </div>

        <div class="form-actions">
            <button class="submit-btn">Save Student</button>
        </div>

    </form>
</div>

@endsection
