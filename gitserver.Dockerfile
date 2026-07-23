FROM node:alpine

RUN apk add --no-cache tini git \
    && npm install -g git-http-server

USER node
WORKDIR /home/node

RUN mkdir -p repos \
    && git init --bare repos/repository.git

ENTRYPOINT ["tini", "--", "git-http-server", "-p", "3000", "/home/node/repos"]
