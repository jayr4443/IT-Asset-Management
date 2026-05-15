# Advanced AI Chatbot

A modern, feature-rich AI chatbot interface powered by DeepSeek-V3 via Hugging Face API.

## 🌟 Features

### User Interface

- **Modern Design**: Beautiful gradient UI with smooth animations
- **Responsive Layout**: Works perfectly on desktop, tablet, and mobile devices
- **Dark Mode Ready**: Professional color scheme that's easy on the eyes
- **Typing Indicators**: Visual feedback when AI is generating responses
- **Auto-scrolling**: Automatically scrolls to latest messages

### Conversation Features

- **Message History**: Maintains conversation context across messages
- **Copy Messages**: One-click copying of any message
- **Edit & Resend**: Edit your previous messages and resend them
- **Regenerate Responses**: Get alternative AI responses
- **Suggestion Chips**: Quick-start conversation topics
- **Message Timestamps**: Track when each message was sent

### Advanced Capabilities

- **Session Management**: Conversation persists during your session
- **Chat Export**: Download your entire conversation as a text file
- **Rate Limiting**: Prevents API abuse (20 requests per minute)
- **Error Handling**: Graceful error messages with retry capability
- **URL Detection**: Automatically converts URLs to clickable links
- **Token Management**: Maintains conversation history within token limits

### Performance & Security

- **Efficient History**: Keeps only last 20 messages to optimize performance
- **Input Validation**: Validates message length and format
- **Connection Timeout**: 30-second timeout for API calls
- **Error Logging**: Server-side error logging for debugging
- **CORS Support**: Proper cross-origin resource sharing headers

## 📋 Requirements

- PHP 7.4 or higher
- cURL extension enabled
- Session support enabled
- Hugging Face API access

## 🚀 Installation

1. **Upload Files**

   ```
   - index.html (main chatbot interface)
   - ai.php (backend API handler)
   - ai_reset.php (session reset handler)
   ```

2. **Configure API Key**

   Open `ai.php` and replace the API key:

   ```php
   $api_key = 'YOUR_HUGGING_FACE_API_KEY_HERE';
   ```

3. **Set Permissions**

   ```bash
   chmod 644 index.html
   chmod 644 ai.php
   chmod 644 ai_reset.php
   ```

4. **Access the Application**

   Navigate to `http://yourdomain.com/index.html`

## 🔧 Configuration

### Adjust Rate Limiting

In `ai.php`, modify the rate limit:

```php
// Change from 20 to your desired limit
if ($_SESSION['request_count'] >= 20 && $time_diff < 60) {
```

### Change AI Model

In `ai.php`, update the model:

```php
$model = 'deepseek-ai/DeepSeek-V3-0324'; // Change to any compatible model
```

### Adjust Response Length

In `ai.php`, modify max tokens:

```php
"max_tokens" => 500, // Increase for longer responses
```

### Customize System Prompt

In `ai.php`, edit the system message:

```php
"content" => "You are an advanced AI assistant..." // Customize behavior
```

## 💡 Usage Tips

1. **Starting a Conversation**
   - Click on suggestion chips for quick start
   - Type your message and press Enter or click Send
   - Use Shift+Enter for line breaks

2. **Managing Messages**
   - Hover over messages to see action buttons
   - Click "Copy" to copy message text
   - Click "Edit" to modify and resend
   - Click "Regenerate" on AI responses for alternatives

3. **Exporting Conversations**
   - Click "Export" in header to download chat history
   - File includes timestamps and full conversation

4. **Resetting Chat**
   - Click "Reset" to clear all messages
   - Confirmation dialog prevents accidental resets

## 🎨 Customization

### Change Color Scheme

Edit the CSS gradient in `index.html`:

```css
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
```

### Modify Message Bubble Style

Adjust the `.message-content` class:

```css
.message-content {
  border-radius: 12px; /* Change corner rounding */
  padding: 12px 16px; /* Adjust spacing */
}
```

### Update Suggestion Chips

Modify the suggestions in `index.html`:

```javascript
<div class="suggestion-chip" onclick="fillInput('Your custom suggestion')">
  Your custom suggestion
</div>
```

## 🔍 Troubleshooting

### "Connection error" message

- Check your internet connection
- Verify Hugging Face API is accessible
- Check API key is valid
- Review error.log file for details

### "Rate limit exceeded"

- Wait 60 seconds before sending more messages
- Adjust rate limit in ai.php if needed

### Messages not appearing

- Check browser console for JavaScript errors
- Verify PHP session is working
- Ensure JSON responses are valid

### AI responses are cut off

- Increase max_tokens in ai.php
- Check API usage limits

## 📊 Features Comparison

| Feature            | Basic Version | Advanced Version |
| ------------------ | ------------- | ---------------- |
| Modern UI          | ❌            | ✅               |
| Message Actions    | ❌            | ✅               |
| Export Chat        | ❌            | ✅               |
| Rate Limiting      | ❌            | ✅               |
| Error Handling     | Basic         | Advanced         |
| Mobile Responsive  | Basic         | Optimized        |
| Typing Indicator   | Basic         | Animated         |
| URL Detection      | ❌            | ✅               |
| Session Management | Basic         | Advanced         |
| Token Management   | ❌            | ✅               |

## 🛡️ Security Considerations

1. **API Key Protection**
   - Never commit API keys to version control
   - Use environment variables for production
   - Rotate keys regularly

2. **Input Validation**
   - Message length is limited to 2000 characters
   - JSON input is validated
   - XSS protection via HTML escaping

3. **Rate Limiting**
   - Prevents API abuse
   - Protects against DoS attacks
   - Configurable limits

## 📝 API Response Format

Successful response:

```json
{
  "reply": "AI generated response text",
  "error": false,
  "tokens_used": {
    "prompt_tokens": 100,
    "completion_tokens": 50,
    "total_tokens": 150
  }
}
```

Error response:

```json
{
  "reply": "Error message",
  "error": true
}
```

## 🔄 Update History

### Version 2.0 (Advanced)

- Complete UI redesign with modern aesthetics
- Added message actions (copy, edit, regenerate)
- Implemented chat export functionality
- Added rate limiting and security features
- Improved error handling and logging
- Mobile-responsive design
- URL detection and linking
- Typing indicators with animation
- Session management improvements

### Version 1.0 (Basic)

- Initial release
- Basic chat functionality
- Simple UI

## 📄 License

This project is provided as-is for educational and personal use.

## 🤝 Support

For issues or questions:

1. Check the troubleshooting section
2. Review error.log for server-side errors
3. Check browser console for client-side errors

## 🎯 Future Enhancements

Potential features for future versions:

- [ ] Voice input/output
- [ ] Image generation support
- [ ] Multi-language support
- [ ] Theme customization
- [ ] Conversation search
- [ ] Message reactions
- [ ] File attachment support
- [ ] User authentication
- [ ] Conversation sharing
- [ ] Analytics dashboard

---

**Enjoy your advanced AI chatbot! 🚀**
