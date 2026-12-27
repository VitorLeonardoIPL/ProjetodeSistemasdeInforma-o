package com.example.frotagestandroid;

import android.content.Context;
import android.content.Intent;
import android.content.SharedPreferences;
import android.os.Bundle;

import androidx.fragment.app.Fragment;

import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;

import com.example.frotagestandroid.databinding.FragmentPerfilBinding;

//ecra do perfil do colaborador
//Mostra o nome, a função e o username que ficaram guardados no SharedPreferences quando se fez login e o botão para terminar sessão.
//É carregado pelo MenuMainActivity (barra lateral ou barra de baixo).
public class PerfilFragment extends Fragment {

    //class binding gerada pelo layout fragment_perfil
    private FragmentPerfilBinding binding;

    public PerfilFragment() {
        // Required empty public constructor
    }

    @Override
    public View onCreateView(LayoutInflater inflater, ViewGroup container,
                             Bundle savedInstanceState) {

        binding=FragmentPerfilBinding.inflate(inflater,container,false);
        carregarPerfil();

        //botao para sair da conta
        binding.btnTerminarSessao.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                //volta ao login e fecha o menu para nao dar para voltar atras
                Intent intent=new Intent(requireActivity(), LoginActivity.class);
                startActivity(intent);
                requireActivity().finish();
            }
        });
        return binding.getRoot();
    }

    private void carregarPerfil() {
        //o username foi guardado no shared pelo MenuMainActivity quando fiz login
        SharedPreferences shared=requireContext().getSharedPreferences("PREFERENCIAS", Context.MODE_PRIVATE);
        binding.tvUsername.setText(shared.getString("USERNAME","Sem username"));
        //o nome (do condutor) e a funçao foram guardados pelo loginAPI
        binding.tvNome.setText(shared.getString("NOME",""));
        binding.tvFuncao.setText(shared.getString("FUNCAO",""));
    }
}
