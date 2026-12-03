PROXY_URL="http://proxy.cotarelo.ga:8080"
NO_PROXY_LIST="localhost,127.0.0.1,::1,172.17.0.0/16,172.18.0.0/16"

# 1. Demonio de Docker (systemd)
sudo mkdir -p /etc/systemd/system/docker.service.d
sudo tee /etc/systemd/system/docker.service.d/http-proxy.conf > /dev/null <<EOF
[Service]
Environment="HTTP_PROXY=${PROXY_URL}"
Environment="HTTPS_PROXY=${PROXY_URL}"
Environment="NO_PROXY=${NO_PROXY_LIST}"
EOF

# 2. Cliente Docker (pasa el proxy a los contenedores en build/run)
mkdir -p ~/.docker
cat <<EOF > ~/.docker/config.json
{
  "proxies": {
    "default": {
      "httpProxy": "${PROXY_URL}",
      "httpsProxy": "${PROXY_URL}",
      "noProxy": "${NO_PROXY_LIST}"
    }
  }
}
EOF

# 3. Variables de entorno del sistema (/etc/environment)
sudo sed -i '/_proxy=/Id' /etc/environment
sudo tee -a /etc/environment > /dev/null <<EOF
http_proxy="${PROXY_URL}"
https_proxy="${PROXY_URL}"
HTTP_PROXY="${PROXY_URL}"
HTTPS_PROXY="${PROXY_URL}"
no_proxy="${NO_PROXY_LIST}"
NO_PROXY="${NO_PROXY_LIST}"
EOF

# 4. APT y Git
sudo tee /etc/apt/apt.conf.d/95proxies > /dev/null <<EOF
Acquire::http::Proxy "${PROXY_URL}";
Acquire::https::Proxy "${PROXY_URL}";
EOF
git config --global http.proxy "${PROXY_URL}" 2>/dev/null || true
git config --global https.proxy "${PROXY_URL}" 2>/dev/null || true

# 5. Recargar y reiniciar Docker
sudo systemctl daemon-reload
sudo systemctl restart docker

# 6. Activar en la sesión actual
export http_proxy="${PROXY_URL}" https_proxy="${PROXY_URL}" HTTP_PROXY="${PROXY_URL}" HTTPS_PROXY="${PROXY_URL}" no_proxy="${NO_PROXY_LIST}" NO_PROXY="${NO_PROXY_LIST}"
