def shellCMD(cmd) {
    steps.sh(script: '#!/bin/sh -e\n'+ cmd, returnStdout: true)
}

pipeline {
    agent any
    options {
        timeout(time: 10, unit: 'MINUTES') // timeout on whole pipeline job
    }
    environment {
        MATTERMOST_CHANNEL = 'jenkins-deployment'
        JENKINS_SSH_KEY_ID = 'jenkins-ssh-key'
        SERVER_HOST = '193.203.161.187'
        SERVER_USER = 'preli4306'
        SERVER_UPLOAD_PATH = '/home/prelive-nims.innvonix.in/public_html/'
    }
    stages {
        stage('Pacakging build folder') {
            steps {
                script {
                    shellCMD("rm -rf ./package || true")
                    shellCMD("mkdir ./package")
                    shellCMD("cp -r assets ./package/")
                    shellCMD("cp -r invx_code_application ./package/")
                    shellCMD("tar -czf package.tar.gz ./package/")
                }
            }
        }
        stage('Uploading build package') {
            steps {
                script {
                    echo "Copying files to $SERVER_UPLOAD_PATH"
                    shellCMD("scp package.tar.gz $SERVER_USER@$SERVER_HOST:$SERVER_UPLOAD_PATH")
                }
            }
        }
        stage('Deploying new changes on server') {
            steps {
                script {
                    sh """ssh -tt $SERVER_USER@$SERVER_HOST << EOF 
                    cd $SERVER_UPLOAD_PATH
                    tar -xzf package.tar.gz
                    /usr/bin/cp -r package/* ./
                    rm -f package.tar.gz
                    rm -rf package
                    exit 0
                    EOF"""
                }
            }
        }
    }
    post {
        always {
            script {
                // Do clean up. 
                echo "Pipeline finished"
                echo "Cleaning workspace"
                dir("${env.WORKSPACE}@tmp") {
                    deleteDir()
                }
                dir("${env.WORKSPACE}@script") {
                    deleteDir()
                }
                dir("${env.WORKSPACE}@script@tmp") {
                    deleteDir()
                }
            }
        }
        success {
            script {
                echo "Build succeeded, finishing up"
                if(env.MATTERMOST_CHANNEL){
                    mattermostSend color: 'good', text: '@here', message: 'Jenkins build pipeline succeeded', channel: "$MATTERMOST_CHANNEL"
                }
            }
        }
        failure {
            script{
                echo "Build failed"
                if(env.MATTERMOST_CHANNEL){
                    mattermostSend color: 'bad', text: '@here', message: 'Jenkins build pipeline failed', channel: "$MATTERMOST_CHANNEL"
                }
            }
        }
    }
}
