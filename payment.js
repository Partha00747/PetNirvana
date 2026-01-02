const {
  createApp
} = Vue;

createApp({
  data() {
    return {
      // Retrieve cart items from localStorage (this includes price and quantity for each item)
      cartItems: JSON.parse(localStorage.getItem('petnirvana-cart')) || [],
      fullName: '',
      address: '',
      city: '',
      zip: '',
      phone: '',
      isLoading: false // Loading state when processing the form
    };
  },

  computed: {
    // Calculate the total price of all items (price * quantity)
    cartTotal() {
      return this.cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    },

    // Calculate GST (12% of the cart total)
    gst() {
      return (this.cartTotal * 0.05).toFixed(2); // 12% GST
    },



    // Calculate the total to pay (Subtotal + GST + Tax + Shipping Fee ₹120)
    totalToPay() {
      return (this.cartTotal * 1.07 + 120).toFixed(2); // Total = Subtotal + GST + Tax + Shipping Fee ₹120
    }
  },
  methods: {
    handlePayment() {
      if (!this.selectedPayment) {
        alert("Please select a payment method.");
        return;
      }

      // Store the selected payment method in localStorage (optional)
      localStorage.setItem('selectedPayment', this.selectedPayment);

      // Proceed with the payment process (e.g., redirect to payment gateway)
      alert(`Payment method: ${this.selectedPayment}. Proceeding to the payment gateway...`);

      // Simulate redirect to the payment gateway (or real integration can go here)
      window.location.href = 'ConfirmPayment.html'; // Update this URL with your payment gateway
    }
  }
}).mount('#app');