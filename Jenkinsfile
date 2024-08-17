pipeline {
    agent any

    environment {
        PHP = '/usr/bin/php8.2'
        PROJECT_DIRECTORY_DEV = '/var/www/html/seaint/'
        PROJECT_DIRECTORY_PROD = '/var/www/html/seaint/'
    }

    stages {
        stage('Checkout') {
            steps {
                script {
                    if (env.BRANCH_NAME == 'main') {
                        git branch: 'main', credentialsId: 'ssh-key-github', url: 'git@github.com:erickGuirola89/seaint.git'
                    } else if (env.BRANCH_NAME == 'develop') {
                        git branch: 'develop', credentialsId: 'ssh-key-github', url: 'git@github.com:erickGuirola89/seaint.git'
                    } else {
                        error("Branch ${env.BRANCH_NAME} not allowed for deployment.")
                    }
                }
            }
        }

        stage('Permissions') {
            steps {
                sh 'sudo chown -R $USER:www-data storage'
                sh 'sudo chown -R $USER:www-data bootstrap/cache'
                sh 'sudo chmod -R 770 storage'
                sh 'sudo chmod -R 770 bootstrap/cache'
            }
        }

        stage('Build') {
            steps {
                sh 'composer install --prefer-dist --no-interaction --no-progress --no-suggest'
                sh 'npm install'
                script {
                    if(env.BRANCH_NAME == 'develop') {
                        withCredentials([file(credentialsId: 'env-seaint-dev', variable: 'envSecretFileSeaIntDev')]) {
                            sh 'sudo cp $envSecretFileSeaIntDev .env'
                            sh 'sudo chmod g+r .env'
                            sh 'sudo chmod o+r .env'
                        }

                    }else if (env.BRANCH_NAME == 'main') {
                        withCredentials([file(credentialsId: '.env', variable: 'endSecretFileSeaInt')]) {
                            sh 'sudo cp $endSecretFileSeaInt .env'
                            sh 'sudo chmod g+r .env'
                            sh 'sudo chmod o+r .env'
                        }
                    }
                }
            }
        }

        stage('Configuration') {
            steps {
                sh 'sudo php artisan optimize:clear'
                //sh 'sudo php artisan key:generate'
            }
        }

        stage('Testing') {
            steps {
                sh 'sudo php artisan test'
            }
        }

        stage('Deploying') {
            steps {
                script {
                    if (env.BRANCH_NAME == 'develop') {
                        echo 'Desplegando en servidor de desarrollo...'
                        // Deploy to Development Server
                        sshagent(['sea-dev-key']) {
                            sh 'ssh -o StrictHostKeyChecking=no erick_guirola@10.0.0.13 uptime'
                            sh 'rsync -avzn --no-perms --no-owner --no-group --partial --ignore-errors --no-perms --timeout=300 --progress ./ erick_guirola@10.0.0.13:${PROJECT_DIRECTORY_DEV}'
                            sh 'rsync -avz  --progress ./ erick_guirola@10.0.0.13:${PROJECT_DIRECTORY_DEV}'
                            sh 'ssh -o StrictHostKeyChecking=no erick_guirola@10.0.0.13 "sudo systemctl restart apache2"'
                        }
                    } else if (env.BRANCH_NAME == 'main') {
                        // Deploy to Production Server
                        echo 'Desplegando en servidor de producción...'

                        sshagent(['sea-prod-key']) {
                            sh 'ssh -o StrictHostKeyChecking=no ubuntu@52.37.8.205 uptime'
                            sh 'rsync -avzn --no-perms --no-owner --no-group --partial --ignore-errors --no-perms --timeout=300 --progress ./ ubuntu@52.37.8.205:${PROJECT_DIRECTORY_PROD}'
                            sh 'rsync -avz  --progress ./ ubuntu@52.37.8.205:${PROJECT_DIRECTORY_PROD}'
                            sh 'ssh -o StrictHostKeyChecking=no ubuntu@52.37.8.205 "sudo chmod -R 777 /var/www/html/seaint"'
                            sh 'ssh -o StrictHostKeyChecking=no ubuntu@52.37.8.205 "sudo systemctl restart apache2"'
                        }
                    }
                }
            }
        }
    }

    post {
        success {
            echo '¡Despliegue completado con éxito!'
        }
        failure {
            echo 'Error durante el despliegue.'
        }
    }
}
