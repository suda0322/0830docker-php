const http = require('http');
const { Server } = require("socket.io");

const server = http.createServer();
const io = new Server(server, {
  cors: {
    origin: "*", // 本番環境ではセキュリティのため、接続を許可するドメインを具体的に指定してください
    methods: ["GET", "POST"]
  }
});

// ユーザーが接続してきたときの処理
io.on('connection', (socket) => {
  console.log('a user connected'); // ターミナルにログを表示

  // 接続してきたユーザーにだけメッセージを送信
  socket.emit('message', 'WebSocketサーバーへようこそ！');

  // ユーザーが切断したときの処理
  socket.on('disconnect', () => {
    console.log('user disconnected'); // ターミナルにログを表示
  });
});

// 3000番ポートでサーバーを起動
server.listen(3000, () => {
  console.log('WebSocket server listening on *:3000');
});