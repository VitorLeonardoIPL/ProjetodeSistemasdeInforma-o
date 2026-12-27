plugins {
    alias(libs.plugins.android.application)
}

android {
    namespace = "com.example.frotagestandroid"
    compileSdk {
        version = release(36) {
            minorApiLevel = 1
        }
    }

//So fazer uma vez e a seguir sync
    buildFeatures { viewBinding=true }

    defaultConfig {
        applicationId = "com.example.frotagestandroid"
        minSdk = 27
        targetSdk = 36
        versionCode = 1
        versionName = "1.0"

        testInstrumentationRunner = "androidx.test.runner.AndroidJUnitRunner"
    }

    buildTypes {
        release {
            optimization {
                enable = false
            }
        }
    }
    compileOptions {
        sourceCompatibility = JavaVersion.VERSION_11
        targetCompatibility = JavaVersion.VERSION_11
    }
}

dependencies {
    implementation(libs.activity.ktx)
    implementation(libs.appcompat)
    implementation(libs.constraintlayout)
    implementation(libs.material)
    testImplementation(libs.junit)
    androidTestImplementation(libs.espresso.core)
    androidTestImplementation(libs.ext.junit)
    //biblioteca da RecyclerView (listas), a mesma do Books_Login
    implementation ("androidx.recyclerview:recyclerview:1.4.0")
    //Volley: faz os pedidos à API sem parar a app, a mesma do Books_Login (depois de juntar fazer Sync)
    implementation("com.android.volley:volley:1.2.1")
}