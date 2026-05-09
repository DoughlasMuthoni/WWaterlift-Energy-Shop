<div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

    {{-- Customer Details --}}
    <div class="lg:col-span-3">
        <div class="bg-white rounded-xl border border-border p-6">
            <h2 class="font-bold text-dark-text text-lg mb-5">Delivery Details</h2>

            @error('cart') <p class="text-red-500 text-sm mb-4">{{ $message }}</p> @enderror

            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-dark-text mb-1">Full Name *</label>
                    <input id="name" type="text" wire:model="name" class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand" required aria-describedby="name-error">
                    @error('name') <p id="name-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-dark-text mb-1">Email Address *</label>
                        <input id="email" type="email" wire:model="email" class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand" required aria-describedby="email-error">
                        @error('email') <p id="email-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-dark-text mb-1">Phone Number *</label>
                        <input id="phone" type="tel" wire:model="phone" placeholder="+254..." class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand" required aria-describedby="phone-error">
                        @error('phone') <p id="phone-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-sm font-medium text-dark-text mb-1">Delivery Address *</label>
                    <input id="address" type="text" wire:model="address" placeholder="Street, Estate, Building" class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand" required aria-describedby="address-error">
                    @error('address') <p id="address-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="county" class="block text-sm font-medium text-dark-text mb-1">County *</label>
                    <select id="county" wire:model="county" class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand" required aria-describedby="county-error">
                        <option value="">Select County</option>
                        @foreach(['Nairobi','Mombasa','Kisumu','Nakuru','Eldoret','Thika','Machakos','Nyeri','Meru','Kakamega','Kisii','Garissa','Malindi','Lamu','Kitale','Bungoma','Kericho','Migori','Homa Bay','Siaya','Vihiga','Trans-Nzoia','West Pokot','Bomet','Nandi','Uasin Gishu','Elgeyo-Marakwet','Baringo','Laikipia','Samburu','Isiolo','Marsabit','Mandera','Wajir','Tana River','Kilifi','Kwale','Taita-Taveta','Kajiado','Narok','Kericho','Bomet','Kirinyaga','Murang\'a','Kiambu','Nyandarua','Nyahururu','Embu','Tharaka-Nithi','Meru','Isiolo'] as $c)
                        <option value="{{ $c }}" {{ $county === $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                    @error('county') <p id="county-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <button
                wire:click="proceedToPayment"
                wire:loading.attr="disabled"
                class="mt-6 w-full bg-accent hover:bg-accent-dark text-white font-bold py-3 rounded-lg transition-colors disabled:opacity-60 focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 flex items-center justify-center gap-2"
            >
                <span wire:loading.remove wire:target="proceedToPayment">Pay with PesaPal →</span>
                <span wire:loading wire:target="proceedToPayment">Redirecting to payment...</span>
            </button>

            <p class="text-xs text-muted text-center mt-3">You will be redirected to PesaPal's secure payment page. M-Pesa, card, and bank payments accepted.</p>
        </div>
    </div>

    {{-- Order Summary --}}
    <div class="lg:col-span-2">
        <div class="bg-surface rounded-xl p-5">
            <h2 class="font-bold text-dark-text mb-4">Your Order</h2>
            <div class="space-y-3 mb-4">
                @foreach($cartItems as $item)
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-lg overflow-hidden bg-white flex-shrink-0">
                        @if($item->product->primary_image_path)
                        <img src="{{ Storage::url($item->product->primary_image_path) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-brand/10"><span class="text-brand text-xs font-bold">WE</span></div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-dark-text leading-snug">{{ $item->product->name }}</p>
                        <p class="text-xs text-muted">Qty: {{ $item->quantity }}</p>
                    </div>
                    <p class="text-sm font-bold text-dark-text">KES {{ number_format($item->subtotal(), 0) }}</p>
                </div>
                @endforeach
            </div>
            <div class="border-t border-border pt-3">
                <div class="flex justify-between font-bold text-dark-text">
                    <span>Total</span>
                    <span>KES {{ number_format($total, 0) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
