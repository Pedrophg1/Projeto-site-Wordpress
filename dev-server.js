const fs = require("fs");
const http = require("http");
const path = require("path");

const root = __dirname;
const port = Number(process.env.PORT) || 3000;
const clients = new Set();

const mimeTypes = {
  ".html": "text/html; charset=utf-8",
  ".css": "text/css; charset=utf-8",
  ".js": "text/javascript; charset=utf-8",
  ".png": "image/png",
  ".jpg": "image/jpeg",
  ".jpeg": "image/jpeg",
  ".gif": "image/gif",
  ".svg": "image/svg+xml",
  ".ico": "image/x-icon",
  ".webp": "image/webp",
};

const liveReloadScript = `
<script>
  (() => {
    const events = new EventSource("/__live-reload");
    events.addEventListener("reload", () => location.reload());
  })();
</script>`;

function sendReload() {
  for (const client of clients) {
    client.write("event: reload\\ndata: now\\n\\n");
  }
}

function safePath(urlPath) {
  const requested = decodeURIComponent(urlPath.split("?")[0]);
  const filePath = requested === "/" ? "/indexsiteexemplo.html" : requested;
  const resolved = path.resolve(root, `.${filePath}`);

  if (!resolved.startsWith(root)) {
    return null;
  }

  return resolved;
}

const server = http.createServer((req, res) => {
  if (req.url === "/__live-reload") {
    res.writeHead(200, {
      "Content-Type": "text/event-stream",
      "Cache-Control": "no-cache",
      Connection: "keep-alive",
    });
    res.write("\\n");
    clients.add(res);
    req.on("close", () => clients.delete(res));
    return;
  }

  const filePath = safePath(req.url || "/");

  if (!filePath || !fs.existsSync(filePath) || fs.statSync(filePath).isDirectory()) {
    res.writeHead(404, { "Content-Type": "text/plain; charset=utf-8" });
    res.end("Arquivo nao encontrado.");
    return;
  }

  const ext = path.extname(filePath).toLowerCase();
  const type = mimeTypes[ext] || "application/octet-stream";

  if (ext === ".html") {
    const html = fs.readFileSync(filePath, "utf8").replace("</body>", `${liveReloadScript}</body>`);
    res.writeHead(200, { "Content-Type": type, "Cache-Control": "no-cache" });
    res.end(html);
    return;
  }

  res.writeHead(200, { "Content-Type": type, "Cache-Control": "no-cache" });
  fs.createReadStream(filePath).pipe(res);
});

let timer;
function watchFolder(folder) {
  const fullPath = path.join(root, folder);

  if (!fs.existsSync(fullPath)) {
    return;
  }

  fs.watch(fullPath, { recursive: true }, () => {
    clearTimeout(timer);
    timer = setTimeout(sendReload, 120);
  });
}

[".", "css", "js", "assets"].forEach(watchFolder);

server.listen(port, () => {
  console.log(`Site rodando em http://localhost:${port}`);
  console.log("Live reload ativo. Salve um arquivo para recarregar o navegador.");
});
