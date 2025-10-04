<?php
use App\Models\Video;
use App\Models\Category;
?>
@extends('front.layouts.app')

@section('content')
<div class="intro-coverphoto">
    <img src="{{ asset('front-img/banner.jpg')}}" class="img-fluid" alt="mizan vai">
</div>

<div class="container">
    <div class="text-center">
        <h2 class="title">SELECT A FORM</h2>

        <!-- Radio Buttons -->
        <div>
            <!-- Radio Buttons -->
            <label>
                <input type="radio" name="formSelector" value="form1" onclick="showForm('form1')" checked> General
            </label>
            <label>
                <input type="radio" name="formSelector" value="form2" onclick="showForm('form2')"> Event
            </label>
        </div>
    </div>

    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
   @endif


    <!-- Forms -->
    <form action="{{ route('submit.form') }}" method="POST">
        @csrf
        <div id="form1" class="form-container active mt-4">
            <div class="row">
                <!-- Name Field -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="pb-2">Name *</label>
                        <input type="text" name="fname" class="form-control @error('fname') is-invalid @enderror"
                            value="{{ old('fname') }}"  placeholder="Enter Your First Name" >

                        @error('fname')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="pb-2">Last Name *</label>
                        <input type="text" name="lname" class="form-control @error('lname') is-invalid @enderror"
                            value="{{ old('lname') }}" placeholder="Enter Your Last Name">

                        @error('lname')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Email Field -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="pb-2">Email *</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" placeholder="Enter Your Email" required>

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="pb-2">Phone</label>
                        <input type="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone') }}" placeholder="Enter Your Phone">

                        @error('phone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Subject Field -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="pb-2">Subject *</label>
                        <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror"
                            value="{{ old('subject') }}"  placeholder="Enter Your Subject">

                        @error('subject')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Message Field -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="pb-2">Message *</label>
                        <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="5"
                             required placeholder="Enter Your Message">{{ old('message') }}</textarea>

                        @error('message')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <input class="btn btn-primary" type="submit" value="Submit">
        </div>
    </form>

    <div id="form2" class="form-container mt-4">
        <form action="{{ route('booking.store') }}" method="POST">

            @csrf

            <div class="row">
                <!-- Name Input -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="name" class="pb-2">Name *</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="Enter Your Name" required>
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Email Input -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="email" class="pb-2">Email *</label>
                        <input type="email" name="email" id="email"
                               class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                               placeholder="Enter Your Email" required>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Phone Input -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="phone" class="pb-2">Phone *</label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}" placeholder=" Enter Your Phone" required>
                        @error('phone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row mt-3">

                <!-- Country Input -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="country" class="pb-2">Country *</label>
                        <input type="text" name="country" id="country"
                               class="form-control @error('country') is-invalid @enderror" value="{{ old('country') }}"
                               placeholder=" Enter Country" required>
                        @error('country')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- City Input -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="city" class="pb-2">City *</label>
                        <input type="text" name="city" id="city" class="form-control @error('city') is-invalid @enderror"
                               value="{{ old('city') }}" placeholder="Enter City" required>
                        @error('city')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Event Type Input -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="event_type" class="pb-2">Event Type *</label>
                        <input type="text" name="event_type" id="event_type"
                               class="form-control @error('event_type') is-invalid @enderror" value="{{ old('event_type') }}"
                               placeholder="Enter Event Type" required>
                        @error('event_type')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

            </div>

            <div class="row mt-3">

                <div class="col-md-3">

                    <h6> Proposed Date</h6>
                </div>

                <div class="col-md-4">

                    <input type="date" name="start_date" id="start_date"
                        class="select-ordi form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}"
                        required>
                    @error('start_date')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <div class="col-md-1 text-center">

                    To
                </div>

                <div class="col-md-4">
                    <input type="date" name="end_date" id="end_date"
                        class="select-ordi form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}"
                        required>
                    @error('end_date')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

            </div>

            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="reason" class="pb-2">Reason for Selecting this Date *</label>
                        <textarea class="form-control @error('reason') is-invalid @enderror" id="reason" name="reason"
                                  rows="3" placeholder="Is there any specific reason to select this date?" required>{{ old('reason') }}</textarea>
                        @error('reason')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="ordinance_type" class="pb-2">Type of Ordinance *</label>
                        <select name="ordinance_type" id="ordinance_type" class="select-ordi form-select @error('ordinance_type') is-invalid @enderror"
                                aria-label="Default select example">
                            <option value="" selected disabled >Select type of ordinance</option>
                            <option value="man" {{ old('ordinance_type') == 'man' ? 'selected' : '' }}>Man</option>
                            <option value="woman" {{ old('ordinance_type') == 'woman' ? 'selected' : '' }}>Woman</option>
                            <option value="both" {{ old('ordinance_type') == 'both' ? 'selected' : '' }}>Both</option>
                        </select>
                        @error('ordinance_type')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="vanue_capacity" class="pb-2">Venue Capacity *</label>
                        <input type="number" name="vanue_capacity" id="vanue_capacity"
                               class="form-control @error('vanue_capacity') is-invalid @enderror"
                               value="{{ old('vanue_capacity') }}" placeholder="Enter Venue Capacity">
                        @error('vanue_capacity')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="vanue_address" class="pb-2">Event Venue Address *</label>
                        <textarea class="form-control @error('vanue_address') is-invalid @enderror" id="vanue_address"
                                  name="vanue_address" rows="3" placeholder="Detailed address of the event venue"
                                  required>{{ old('vanue_address') }}</textarea>
                        @error('vanue_address')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="necessity" class="pb-2">Necessity of the Event *</label>
                        <textarea class="form-control @error('necessity') is-invalid @enderror" id="necessity"
                                  name="necessity" rows="3" placeholder="Please describe the necessity of organizing this event"
                                  required>{{ old('necessity') }}</textarea>
                        @error('necessity')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
            </div>


            <div class="mt-3 mb-3">

                <p style="font-weight:900; font-style: italic;">The application must comply with the following
                    conditions:
                </p>
                <ol class="list-group list-group-numbered">
                    <li class="list-group-item">A complete program must be submitted before implementing the event.</li>
                    <li class="list-group-item">The earnings of the person(s) bearing the expenses of the event must be
                        halal.</li>
                    <li class="list-group-item">For women's events, full Shariah-compliant hijab must be maintained, and
                        separate entrances for men and women must be ensured.</li>
                    <li class="list-group-item">If any condition is violated, the authority reserves the right to cancel
                        the
                        event.</li>
                    <li class="list-group-item">The purpose of the event must be solely to spread deen, reform society,
                        and
                        seek Allah’s pleasure.</li>
                    <li class="list-group-item">Fundraising cannot be the purpose of organizing the event.</li>
                    <li class="list-group-item">The event cannot be organized to oppose any individual or group, nor to
                        implement any political agenda.</li>
                    <li class="list-group-item">No elements that could disturb national or social peace and order shall
                        be
                        included.</li>
                    <li class="list-group-item">A strong and capable volunteer service must be provided, responsible for
                        ensuring the safety of the speaker, receiving them, and accompanying them for a short distance
                        after
                        they leave in their vehicle.</li>
                    <li class="list-group-item">If the event is canceled for any reason, it must be communicated three
                        days
                        in advance.</li>
                    <li class="list-group-item">In case of Ahmadullah’s physical illness or any sudden problem, the
                        organizers will be informed. In such a case, no compensation can be claimed.</li>
                    <li class="list-group-item">During the lecture, there must be no noise or disturbance inside the
                        hall/event place.</li>
                    <li class="list-group-item">Attendees must keep their mobile phones switched off or on silent mode
                        during the lecture.</li>
                    <li class="list-group-item">Printed posters, leaflets, banners, etc., must not include any pictures.
                        However, images can be used in online posters, banners, and leaflets intended for digital
                        promotion.
                    </li>
                    <li class="list-group-item">Posters must be reviewed before printing after the design is finalized.
                    </li>
                </ol>
            </div>

            <div class="my-3">
                <input type="checkbox" name="agreement" id="agreementCheckbox"
                       class=" @error('agreement') is-invalid @enderror" {{ old('agreement') ? 'checked' : '' }} required>
                <label for="agreementCheckbox" style="font-weight:600; font-style: italic; color:red;">
                    I have read the aforementioned terms and agree to all the conditions for applying.
                </label>
                @error('agreement')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>

            <input class="btn btn-primary" type="submit" value="Submit">
        </form>
    </div>

    <script>
        // Function to show the selected form
        function showForm(formId) {
            // Hide all forms
            var forms = document.querySelectorAll('.form-container');
            forms.forEach(function(form) {
                form.classList.remove('active');
            });
            // Show the selected form
            var selectedForm = document.getElementById(formId);
            if (selectedForm) {
                selectedForm.classList.add('active');
            }
            // Update the radio button checked state
            var radios = document.querySelectorAll('input[name="formSelector"]');
            radios.forEach(function(radio) {
                radio.checked = radio.value === formId; // Check the matching radio
            });
        }
        // Automatically show the default form on page load
        document.addEventListener('DOMContentLoaded', function() {
            var defaultFormId = 'form1'; // ID of the default form
            showForm(defaultFormId); // Make form1 active
        });

        document.querySelectorAll('.btn-close').forEach(button => {
        button.addEventListener('click', function () {
            this.parentElement.style.display = 'none';
        });
    });
    </script>

</div>

@endsection
