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
      cities: ['New York', 'Los Angeles', 'Chicago', 'Houston', 'Phoenix', 'Philadelphia', 'San Antonio', 'San Diego', 'Dallas', 'San Jose'], // list of cities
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

    // Calculate Tax (5% of the cart total)
    tax() {
      return (this.cartTotal * 0.02).toFixed(2); // 5% Tax
    },

    // Calculate the total to pay (Subtotal + GST + Tax + Shipping Fee ₹120)
    totalToPay() {
      return (this.cartTotal * 1.07 + 120).toFixed(2); // Total = Subtotal + GST + Tax + Shipping Fee ₹120
    }
  },

  methods: {
    handleFormSubmit(event) {
      event.preventDefault(); // Prevent default form submission

      // Basic validation
      if (!this.fullName || !this.address || !this.city || !this.zip || !this.phone) {
        alert("Please fill in all fields.");
        return;
      }

      // Show loading animation
      this.isLoading = true;



      // Simulate a delay for showing loading animation
      setTimeout(() => {
        // Store shipping details in localStorage
        localStorage.setItem('shippingDetails', JSON.stringify({
          fullName: this.fullName,
          address: this.address,
          city: this.city,
          zip: this.zip,
          phone: this.phone,
        }));

        // After the loading, redirect to the payment page
        window.location.href = 'payment.html'; // Redirect to actual payment page
      }, 2500);
    }
  }
}).mount('#app');