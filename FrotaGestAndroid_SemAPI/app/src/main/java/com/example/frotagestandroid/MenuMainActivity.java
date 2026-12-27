package com.example.frotagestandroid;

import android.content.Context;
import android.content.Intent;
import android.content.SharedPreferences;
import android.os.Bundle;
import android.view.MenuItem;
import android.view.View;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.appcompat.app.ActionBarDrawerToggle;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.content.ContextCompat;
import androidx.core.view.GravityCompat;
import androidx.fragment.app.Fragment;

import com.example.frotagestandroid.databinding.ActivityMenuMainBinding;
import com.example.frotagestandroid.databinding.NavHeaderMainBinding;
import com.google.android.material.navigation.NavigationBarView;
import com.google.android.material.navigation.NavigationView;

//ecrã principal: tem a toolbar, a barra lateral (drawer), a barra de baixo e o espaço onde entram os fragmentos
//O Login abre este ecrã e envia o EMAIL no Intent. As duas barras (lateral e de baixo) levam ao mesmo sitio:
//cada clique troca o fragmento que está no fragmentContainer e marca a opção nas duas barras.
//Para reciclar: para ter outro ecrã nos menus é so criar o fragmento, pôr o item nos menus xml
//e acrescentar um else if nos selecionarItemMenu() e selecionarItemBarra().
public class MenuMainActivity extends AppCompatActivity {

    //códigos usados no startActivityForResult (iguais aos do Books_Login)
    //servem para, no onActivityResult, saber de que ecrã se está a voltar
    //CREATE = voltei do Novo pedido    EDIT = voltei do Detalhe do pedido
    //Onde se usam: no ListaRequisicoesFragment, como MenuMainActivity.CREATE e MenuMainActivity.EDIT
    public static final int CREATE = 10, EDIT = 20;

    //class binding gerada pelo layout activity_menu_main
    private ActivityMenuMainBinding binding;
    private String email;


    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);

        //1º inicializar o ViewBinding
        binding=ActivityMenuMainBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());
        //2º preparar a toolbar e o email no cabeçalho do menu
        carregarToolbar();
        carregarCabecalho();

        //3º ficar à escuta dos cliques na barra lateral
        binding.navigationView.setNavigationItemSelectedListener(new NavigationView.OnNavigationItemSelectedListener() {
            @Override
            public boolean onNavigationItemSelected(MenuItem menuItem) {
                return selecionarItemMenu(menuItem);
            }
        });

        //cliques na barra de baixo, é parecido com o da barra lateral
        binding.bottomNavigation.setOnItemSelectedListener(new NavigationBarView.OnItemSelectedListener() {
            @Override
            public boolean onNavigationItemSelected(@NonNull MenuItem menuItem) {
                return selecionarItemBarra(menuItem);
            }
        });

        //4º abrir logo a lista de requisições
        carregarFragmentoInicial();
    }

    //quando a activity abre ainda não houve cliques no menu, por isso forço a 1ª opção
    private void carregarFragmentoInicial() {
        carregarFragmento(new ListaRequisicoesFragment());
        //selecionar o item do menu
        binding.navigationView.setCheckedItem(R.id.navPedidos);
        //e na barra de baixo, senao ficava marcada a Viagem que é a 1ª
        binding.bottomNavigation.getMenu().findItem(R.id.navPedidos).setChecked(true);
        //mudar o titulo da toolbar
        MenuItem item=binding.navigationView.getMenu().findItem(R.id.navPedidos);
        binding.toolbar.setTitle(item.getTitle());
    }

    //vê qual foi o item clicado na barra lateral pelo id dele
    private boolean selecionarItemMenu(MenuItem menuItem) {
        int id = menuItem.getItemId();
        if (id == R.id.navPedidos) {
            binding.toolbar.setTitle(menuItem.getTitle());
            carregarFragmento(new ListaRequisicoesFragment());
            //marcar o mesmo na barra de baixo
            binding.bottomNavigation.getMenu().findItem(R.id.navPedidos).setChecked(true);
        } else if (id == R.id.navPerfil) {
            binding.toolbar.setTitle(menuItem.getTitle());
            carregarFragmento(new PerfilFragment());
            binding.bottomNavigation.getMenu().findItem(R.id.navPerfil).setChecked(true);
        } else if (id == R.id.navViaturas) {
            //as Viaturas só existem na barra lateral, por isso não há nada para marcar na barra de baixo
            binding.toolbar.setTitle(menuItem.getTitle());
            carregarFragmento(new GrelhaViaturasFragment());
        } else if (id == R.id.navServidor) {
            //a configuração do servidor é uma Activity (também se abre pelo login), abre por cima
            startActivity(new Intent(this, ServidorActivity.class));
            binding.drawerLayout.closeDrawer(GravityCompat.START);
            //false: não marca a opção, porque o ecrã por baixo continua a ser o mesmo
            return false;
        } else if (id == R.id.navLogout) {
            terminarSessao();
        }
        //o Histórico ainda não tem ecrã
        menuItem.setChecked(true);
        binding.drawerLayout.closeDrawer(GravityCompat.START);
        return true;
    }

    //vê qual foi o item clicado na barra de baixo
    //devolver true marca o item, false deixa marcado o que estava
    private boolean selecionarItemBarra(MenuItem menuItem) {
        int id = menuItem.getItemId();
        if (id == R.id.navPedidos) {
            binding.toolbar.setTitle(menuItem.getTitle());
            carregarFragmento(new ListaRequisicoesFragment());
        } else if (id == R.id.navPerfil) {
            binding.toolbar.setTitle(menuItem.getTitle());
            carregarFragmento(new PerfilFragment());
        } else {
            //a Viagem ainda nao tem ecra
            Toast.makeText(this, R.string.indisponivel, Toast.LENGTH_SHORT).show();
            return false;
        }
        //marcar o mesmo na barra lateral
        binding.navigationView.setCheckedItem(id);
        return true;
    }

    //volta ao login e fecha este ecrã para não se poder voltar atrás
    private void terminarSessao() {
        Intent intent=new Intent(this, LoginActivity.class);
        startActivity(intent);
        finish();
    }

    //para preencher com o email
    private void carregarCabecalho() {
        View headerView;
        // 1  - obter o email do intent (foi enviado pela LoginActivity com a chave "EMAIL")
        email = getIntent().getStringExtra("EMAIL");
        //2 - se recebeu email armazena/escreve no Shared
        SharedPreferences shared=getSharedPreferences("PREFERENCIAS", Context.MODE_PRIVATE);
        if(email!=null){
            SharedPreferences.Editor editor= shared.edit();
            editor.putString("EMAIL",email);
            editor.apply();
        } else { //se nao recebeu email vai verificar se existe algum armazenado anteriormente
            email=shared.getString("EMAIL","Sem email");
        }
        //3 - Apresenta na TextView do cabeçalho
        if (binding.navigationView.getHeaderCount() > 0) {
            headerView = binding.navigationView.getHeaderView(0);
            NavHeaderMainBinding headerBinding = NavHeaderMainBinding.bind(headerView);
            headerBinding.tvEmail.setText(email);
        }
    }

    private void carregarToolbar() {
        setSupportActionBar(binding.toolbar);
        //o toggle é o botão das 3 riscas que abre a barra lateral
        ActionBarDrawerToggle drawerToggle = new ActionBarDrawerToggle(this, binding.drawerLayout, binding.toolbar, R.string.menu_abrir, R.string.menu_fechar);
        binding.drawerLayout.addDrawerListener(drawerToggle);
        drawerToggle.syncState();
        drawerToggle.getDrawerArrowDrawable().setColor(ContextCompat.getColor(this, android.R.color.white));
    }

    //getSupportFragmentManager : metodo responsavel por gerir os fragmentos
    //vai colocar no FrameLayout (id=fragmentContainer) o fragmento recebido por parametro
    private void carregarFragmento(Fragment fragment) {
        getSupportFragmentManager()
                .beginTransaction()
                .setReorderingAllowed(true)
                .replace(R.id.fragmentContainer, fragment)
                .commit();
    }
}
