document.querySelectorAll('tr[data-href]').forEach((linha) => {
    linha.addEventListener('click', () => {
        window.location.href = linha.dataset.href;
    });
});

document.querySelectorAll('form[data-confirm]').forEach((formulario) => {
    formulario.addEventListener('submit', (evento) => {
        if (!window.confirm(formulario.dataset.confirm)) {
            evento.preventDefault();
        }
    });
});

const somenteNumeros = (valor) => valor.replace(/\D/g, '');

const cpfValido = (cpf) => {
    const numeros = somenteNumeros(cpf);

    if (numeros.length !== 11 || /^(\d)\1{10}$/.test(numeros)) {
        return false;
    }

    for (let posicao = 9; posicao < 11; posicao += 1) {
        let soma = 0;

        for (let indice = 0; indice < posicao; indice += 1) {
            soma += Number(numeros[indice]) * ((posicao + 1) - indice);
        }

        const digito = ((10 * soma) % 11) % 10;

        if (Number(numeros[posicao]) !== digito) {
            return false;
        }
    }

    return true;
};

const mostrarErroFormulario = (formulario, mensagem) => {
    let aviso = formulario.querySelector('.form-error');

    if (!aviso) {
        aviso = document.createElement('div');
        aviso.className = 'form-error';
        formulario.prepend(aviso);
    }

    aviso.textContent = mensagem;
};

const limparErroFormulario = (formulario) => {
    formulario.querySelector('.form-error')?.remove();
};

const preencherCampo = (formulario, nomeCampo, valor) => {
    const campo = formulario.querySelector(`[name="${nomeCampo}"]`);

    if (campo && valor) {
        campo.value = valor;
        campo.classList.remove('field-invalid');
    }
};

const buscarEnderecoPorCep = async (campoCep) => {
    const formulario = campoCep.closest('form');
    const cep = somenteNumeros(campoCep.value);

    if (!formulario || cep.length !== 8) {
        return;
    }

    try {
        const resposta = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
        const endereco = await resposta.json();

        if (endereco.erro) {
            campoCep.classList.add('field-invalid');
            mostrarErroFormulario(formulario, 'CEP não encontrado. Verifique o número informado.');
            return;
        }

        preencherCampo(formulario, 'logradouro', endereco.logradouro);
        preencherCampo(formulario, 'bairro', endereco.bairro);
        preencherCampo(formulario, 'municipio', endereco.localidade);
        preencherCampo(formulario, 'uf', endereco.uf);

        campoCep.classList.remove('field-invalid');
        limparErroFormulario(formulario);
    } catch {
        campoCep.classList.add('field-invalid');
        mostrarErroFormulario(formulario, 'Não foi possível consultar o CEP agora.');
    }
};

document.querySelectorAll('form[novalidate]').forEach((formulario) => {
    const camposObrigatorios = formulario.querySelectorAll('[required]');

    camposObrigatorios.forEach((campo) => {
        campo.addEventListener('input', () => {
            if (campo.value.trim() !== '') {
                campo.classList.remove('field-invalid');
            }

            limparErroFormulario(formulario);
        });

        campo.addEventListener('change', () => {
            if (campo.value.trim() !== '') {
                campo.classList.remove('field-invalid');
            }

            limparErroFormulario(formulario);
        });
    });

    formulario.addEventListener('submit', (evento) => {
        let temCampoInvalido = false;
        let mensagem = 'Preencha os campos obrigatórios destacados.';

        camposObrigatorios.forEach((campo) => {
            if (campo.value.trim() === '') {
                campo.classList.add('field-invalid');
                temCampoInvalido = true;
            } else {
                campo.classList.remove('field-invalid');
            }
        });

        const campoCpf = formulario.querySelector('[data-cpf][required]');

        if (campoCpf && campoCpf.value.trim() !== '' && !cpfValido(campoCpf.value)) {
            campoCpf.classList.add('field-invalid');
            temCampoInvalido = true;
            mensagem = 'CPF inválido. Verifique o número informado.';
        }

        if (temCampoInvalido) {
            evento.preventDefault();
            mostrarErroFormulario(formulario, mensagem);
            formulario.querySelector('.field-invalid')?.focus();
        } else {
            limparErroFormulario(formulario);
        }
    });
});

document.querySelectorAll('[data-cpf]').forEach((campo) => {
    const aplicarMascaraCpf = () => {
        const valor = somenteNumeros(campo.value).slice(0, 11);
        campo.value = valor
            .replace(/^(\d{3})(\d)/, '$1.$2')
            .replace(/^(\d{3})\.(\d{3})(\d)/, '$1.$2.$3')
            .replace(/\.(\d{3})(\d)/, '.$1-$2');
    };

    campo.addEventListener('input', aplicarMascaraCpf);
    aplicarMascaraCpf();
});

document.querySelectorAll('[data-phone]').forEach((campo) => {
    const aplicarMascaraTelefone = () => {
        const valor = somenteNumeros(campo.value).slice(0, 11);
        campo.value = valor.length <= 10
            ? valor.replace(/^(\d{2})(\d)/, '($1) $2').replace(/(\d{4})(\d)/, '$1-$2')
            : valor.replace(/^(\d{2})(\d)/, '($1) $2').replace(/(\d{5})(\d)/, '$1-$2');
    };

    campo.addEventListener('input', aplicarMascaraTelefone);
    aplicarMascaraTelefone();
});

document.querySelectorAll('[data-cep]').forEach((campo) => {
    const aplicarMascaraCep = () => {
        campo.value = somenteNumeros(campo.value).slice(0, 8).replace(/^(\d{5})(\d)/, '$1-$2');
    };

    campo.addEventListener('input', aplicarMascaraCep);
    campo.addEventListener('blur', () => buscarEnderecoPorCep(campo));
    aplicarMascaraCep();
});

document.querySelectorAll('[data-salary]').forEach((campo) => {
    const aplicarMascaraSalario = () => {
        let valor = campo.value.replace(/[^\d,]/g, '');
        const posicaoVirgula = valor.indexOf(',');

        if (posicaoVirgula !== -1) {
            const antesVirgula = valor.slice(0, posicaoVirgula).slice(0, 6);
            const depoisVirgula = valor.slice(posicaoVirgula + 1).replace(/,/g, '').slice(0, 2);
            valor = `${antesVirgula},${depoisVirgula}`;
        } else {
            valor = valor.slice(0, 6);
        }

        campo.value = valor;
    };

    campo.addEventListener('input', aplicarMascaraSalario);

    campo.addEventListener('blur', () => {
        aplicarMascaraSalario();

        if (campo.value === '') {
            return;
        }

        if (!campo.value.includes(',')) {
            campo.value = `${campo.value},00`;
            return;
        }

        const [reais, centavos = ''] = campo.value.split(',');
        campo.value = `${reais || '0'},${centavos.padEnd(2, '0').slice(0, 2)}`;
    });
});
