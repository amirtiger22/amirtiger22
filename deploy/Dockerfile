# ایمیج تولیدی سایت استایلیست — برای سرور شخصی، نه محیط توسعه
# ساخت:  docker build -f deploy/Dockerfile -t stylist-web .

FROM node:22-bookworm AS build
WORKDIR /app
COPY package*.json ./
RUN npm ci --no-audit --no-fund
COPY . .
RUN npm run build

FROM nginx:1.27-alpine AS serve
COPY deploy/nginx.conf /etc/nginx/conf.d/default.conf
COPY --from=build /app/dist /usr/share/nginx/html
EXPOSE 80
