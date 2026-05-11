<script src="https://js.stripe.com/v3/"></script>

<form id="payment-form">
    <div id="card-element"></div>
    <button type="submit">Pay Now</button>
</form>

<script>
const stripe = Stripe("{{ env('STRIPE_KEY') }}");

fetch("/create-payment", {
    method: "POST",
    headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": "{{ csrf_token() }}"
    }
})
.then(res => res.json())
.then(async (data) => {

    const elements = stripe.elements();
    const card = elements.create("card");
    card.mount("#card-element");

    const form = document.getElementById("payment-form");

    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const result = await stripe.confirmCardPayment(data.clientSecret, {
            payment_method: {
                card: card,
            }
        });

        if (result.paymentIntent.status === 'succeeded') {
            alert("Payment Successful!");

            // 👉 Yahan post create call karo
            window.location.href = "/posts/create";
        }
    });

});
</script>