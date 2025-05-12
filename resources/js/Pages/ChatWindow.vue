<template>
  <div class="chat-window">
    <div class="messages" ref="messages">
      <div 
        v-for="message in messages" 
        :key="message.id" 
        class="message"
        :class="{ system: message.isSystem }"
      >
        <div class="message-header">
          <strong>{{ message.user }}</strong>
          <span class="time">{{ formatTime(message.timestamp) }}</span>
        </div>
        <div class="message-content">{{ message.text }}</div>
      </div>
    </div>
    
    <div class="input-area">
      <input
        v-model="newMessage"
        @keyup.enter="send"
        placeholder="Tapez votre message..."
      />
      <button @click="send" :disabled="!newMessage.trim()">
        Envoyer
      </button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ChatWindow',
  props: {
    messages: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      newMessage: ''
    }
  },
  watch: {
    messages() {
      this.$nextTick(() => {
        this.scrollToBottom()
      })
    }
  },
  mounted() {
    this.scrollToBottom()
  },
  methods: {
    send() {
      if (!this.newMessage.trim()) return
      
      this.$emit('send-message', this.newMessage)
      this.newMessage = ''
    },
    formatTime(date) {
      return new Date(date).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
    },
    scrollToBottom() {
      const container = this.$refs.messages
      container.scrollTop = container.scrollHeight
    }
  }
}
</script>

<style scoped>
.chat-window {
  display: flex;
  flex-direction: column;
  height: 500px;
}

.messages {
  flex: 1;
  overflow-y: auto;
  padding: 10px;
  background: #f9f9f9;
}

.message {
  margin-bottom: 12px;
  padding: 8px;
  background: white;
  border-radius: 4px;
  box-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

.message.system {
  background: #e6f7ff;
}

.message-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 4px;
  font-size: 0.9em;
}

.message-header strong {
  font-weight: bold;
}

.time {
  color: #666;
}

.message-content {
  word-break: break-word;
}

.input-area {
  display: flex;
  padding: 10px;
  border-top: 1px solid #ddd;
  background: white;
}

.input-area input {
  flex: 1;
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 4px;
  margin-right: 8px;
}

.input-area button {
  padding: 8px 16px;
  background: #42b983;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.input-area button:disabled {
  background: #ccc;
  cursor: not-allowed;
}
</style>