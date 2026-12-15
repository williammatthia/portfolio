Fixed the HomeController.php page not being displayed
    Added missing use on line 5
    Fixed incomplete name and commented line 12 because the database file is missing

Created \contact\index.php in the Views folder

Created ContactController.php in the Controllers folder
    Added class to render the contact page

Edited the navbar in base.php to include the link to the contact page lines 34-36

Replaced lowercase letter in line 13 because of a conflict



Documentation sur le processus de Dockerisation:
    Creation de Dockerfile et docker-compose.yml
    Procedure te tests en local avec:
        docker build -t williammatthia/portfolio-efc4:1.0 .
        docker run -d -p 8080:80 --name portfolio williammatthia/portfolio-efc4:1.0
    Upload de l'image sur DOcker Hub