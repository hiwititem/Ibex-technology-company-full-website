<form action="{{ route('contact.send') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
        </div>
        <div class="col-md-6">
            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
        </div>
        <div class="col-12">
            <input type="text" name="subject" class="form-control" placeholder="Subject" required>
        </div>
        <div class="col-12">
            <textarea name="message" class="form-control" rows="5" placeholder="Leave a message here" required></textarea>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary w-100">Send Message</button>
        </div>
    </div>
</form>

@if(session('success'))
    <div class="alert alert-success mt-3">
        {{ session('success') }}
    </div>
@endif
