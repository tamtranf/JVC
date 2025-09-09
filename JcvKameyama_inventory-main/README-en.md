# JcvKameyama_inventory

## To start the development environment using docker

1 - Open the terminal where you cloned it and run:

```bash
 .\development\start-docker.bat
```

2 - At Docker Desktop, confirm the containers are running it not, then start it.

3 - Attach to the container

```bash
 .\development\attach.bat
 #or if you are already in the development folder, run:
 .\attach.bat
```

4 - Complete the installation inside the container. Do it on the first time only.

```bash

# copy the .env.dockerlocal file to .env
cp .env.dockerlocal .env

# install the dependencies
dev-tools install

# migrate the database and seed the data
php artisan migrate --force --seed

```

5 - Run the vue dev server.

```bash
npm run dev
```

6 - Access the application at http://localhost:8090

7 - Access the database admin at http://localhost:8091

- Server: jcv_kameyama_inventory_mysql
- Username: root
- Password: admin

8 - When change the code.

When change the code, do it in the vscode (or similar) and then where you are running the `npm run dev` command, press `r+Enter`, and it will reload the page.

## Using local machine

You can also run the development environment using your local machine for a better performance. Or create a mix of both, as for example run mysql on the container and the rest on your local machine.
