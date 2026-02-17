<<<<<<< HEAD
# Sistema de Monitoramento de Carga do Servidor

## 📋 Descrição

Sistema web para monitoramento em tempo real da carga média de servidores Linux. Fornece uma interface simples e visual para acompanhar o desempenho do servidor através de indicadores de carga em 1, 5 e 15 minutos.

## 🎯 Funcionalidades

- **Monitoramento de Carga**: Exibe a carga média do servidor em três períodos:
  - 1 minuto
  - 5 minutos
  - 15 minutos

- **Alerta Visual**: Sistema de indicador luminoso que muda de cor:
  - 🟢 **Verde** (OK): Quando a carga está abaixo de 25.00
  - 🔴 **Vermelho** (Atenção): Quando a carga atinge ou ultrapassa 25.00

- **Atualização Automática**: A página se atualiza automaticamente a cada 120 segundos

- **Interface Responsiva**: Layout centralizado e fácil de visualizar

## 🛠️ Requisitos

- **PHP** 5.0 ou superior
- **Servidor Web** (Apache, Nginx, etc.)
- **Sistema Operacional**: Linux (necessário para `sys_getloadavg()`)

## 📦 Instalação

1. Copie o arquivo `index.php` para o diretório de seu servidor web:
```bash
cp index.php /var/www/html/
```

2. Configure as permissões de leitura:
```bash
chmod 644 /var/www/html/index.php
```

3. Acesse através do navegador:
```
http://seu-servidor/index.php
```

## 🔧 Configuração

### Modificar o intervalo de atualização

Altere o valor no meta tag `http-equiv="refresh"`:
```html
<meta http-equiv="refresh" content="120"> <!-- Alterar para o tempo desejado em segundos -->
```

### Ajustar o limite de alerta

Modifique o valor no código PHP:
```php
if($loadAverage[0] >= 25){  // Alterar 25 para o valor desejado.
```

## 📊 Entendendo a Carga Média

- **Load Average 1 min**: Representa a carga no último minuto
- **Load Average 5 min**: Média dos últimos 5 minutos
- **Load Average 15 min**: Média dos últimos 15 minutos

Em um servidor com N núcleos de processador:
- Carga = número de processos utilizando CPU
- Valor ideal: ≤ N (número de núcleos)
- Valores acima de N indicam que há processos aguardando pela CPU

## 🎨 Personalização

### Logo
Para alterar a logo, modifique a URL da imagem:
```php


### Estilos CSS
Customize o arquivo CSS na seção `<style>` do documento HTML.

## 📝 Estrutura do Arquivo

```
index.php
├── Função getLoadAverage()  - Obtém dados de carga do servidor
├── HTML/CSS                  - Interface visual
└── Lógica PHP               - Processamento e condicionalidade
```

## 🚀 Uso

1. Abra a página no navegador de um PC ou celular
2. Observe os valores de carga média
3. Verifique o indicador luminoso
4. A página será atualizada automaticamente conforme configurado

## ⚠️ Notas Importantes

- A função `sys_getloadavg()` retorna `false` se não disponível no sistema
- Este script funciona apenas em servidores Linux
- O limite de 25.00 é apenas um exemplo e deve ser ajustado conforme sua realidade
- Considere usar HTTPS em ambientes de produção

## 📧 Suporte

Para mais informações sobre monitoramento de servidores, consulte a documentação de sua plataforma de hospedagem.

## 📄 Licença

Sistema desenvolvido para uso interno da WebEdu.

---

**Última atualização**: Fevereiro de 2026