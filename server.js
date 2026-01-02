const express = require('express');
const bodyParser = require('body-parser');
const fs = require('fs');
const path = require('path');

const app = express();
app.use(bodyParser.urlencoded({
  extended: true
}));
app.use(bodyParser.json());

// Store subscriptions in JSON file (replace with database in production)
const SUBSCRIBERS_FILE = path.join(__dirname, 'subscribers.json');

// Newsletter endpoint
app.post('/api/newsletter', (req, res) => {
  const email = req.body.email;

  // Validate email
  if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    return res.status(400).json({
      error: 'Invalid email address'
    });
  }

  // Read existing subscribers
  fs.readFile(SUBSCRIBERS_FILE, (err, data) => {
    let subscribers = [];
    if (!err) subscribers = JSON.parse(data.toString());

    // Check for duplicates
    if (subscribers.includes(email)) {
      return res.status(409).json({
        error: 'Email already subscribed'
      });
    }

    // Add new subscriber
    subscribers.push(email);

    // Save to file
    fs.writeFile(SUBSCRIBERS_FILE, JSON.stringify(subscribers), (err) => {
      if (err) return res.status(500).json({
        error: 'Subscription failed'
      });
      res.json({
        message: 'Thank you for subscribing! 🐾'
      });
    });
  });
});

const PORT = process.env.PORT || 3000;
app.listen(PORT, () => console.log(`Server running on port ${PORT}`));