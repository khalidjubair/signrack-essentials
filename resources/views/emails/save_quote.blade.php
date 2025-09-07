<!DOCTYPE html>
<html>
<head>
    <title>Saved and Downloaded: New Quote</title>
</head>
<body>
    <p>Hello</p>
    <p>A new quote has been saved in the system. Please find the details below</p>
    
    @if($lead->customer_name || $lead->company_name || $lead->email_address || $lead->phone_number || $lead->zip_code || $lead->source)
        <h4>Customer Information:</h4>
        <ul>
            @if($lead->customer_name) <li><strong>Name:</strong> {{ $lead->customer_name }}</li> @endif
            @if($lead->company_name) <li><strong>Company Name:</strong> {{ $lead->company_name }}</li> @endif
            @if($lead->email_address) <li><strong>Email Address:</strong> {{ $lead->email_address }}</li> @endif
            @if($lead->phone_number) <li><strong>Phone Number:</strong> {{ $lead->phone_number }}</li> @endif
            @if($lead->street_address) <li><strong>Business Address:</strong> {{ $lead->street_address }}</li> @endif
            @if($lead->zip_code) <li><strong>Zip Code:</strong> {{ $lead->zip_code }}</li> @endif
            @if($lead->state) <li><strong>State:</strong> {{ $lead->state }}</li> @endif
            @if($lead->source) <li><strong>Source Link:</strong> {{ $lead->source }}</li> @endif
        </ul>
    @endif

    @if($lead->description)
        <h4>Additional Description:</h4>
        <p>{{ $lead->description }}</p>
    @endif

    @if($lead->height || $lead->width || $lead->visibility || $lead->display_model || $lead->pixel_pitch || $lead->installation || $lead->existing_structure || $lead->backlit || $lead->lightbox_height || $lead->lightbox_width || $lead->price)
        <h4>Quote Details:</h4>
        <ul>
            @if($lead->height) <li><strong>Height:</strong> {{ $lead->height }}</li> @endif
            @if($lead->width) <li><strong>Width:</strong> {{ $lead->width }}</li> @endif
            @if($lead->visibility) <li><strong>Visibility:</strong> {{ $lead->visibility }}</li> @endif
            @if($lead->display_model) <li><strong>Display Model:</strong> {{ $lead->display_model }}</li> @endif
            @if($lead->pixel_pitch) <li><strong>Pixel Pitch:</strong> {{ $lead->pixel_pitch }}</li> @endif
            @if($lead->installation) <li><strong>Installation:</strong> {{ $lead->installation }}</li> @endif
            @if($lead->existing_structure) <li><strong>Existing Structure:</strong> {{ $lead->existing_structure }}</li> @endif
            @if($lead->backlit) <li><strong>Backlit:</strong> {{ $lead->backlit }}</li> @endif
            @if($lead->lightbox_height) <li><strong>Lightbox Height:</strong> {{ $lead->lightbox_height }}</li> @endif
            @if($lead->lightbox_width) <li><strong>Lightbox Width:</strong> {{ $lead->lightbox_width }}</li> @endif
            @if($lead->price) <li><strong>Price:</strong> {{ $lead->price }}</li> @endif
        </ul>
    @endif
</body>
</html>
