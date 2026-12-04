-- =====================================================================
-- Dados de EXEMPLO para desenvolvimento do site Horizonte Livre Turismo
-- Importe DEPOIS de horizonte_livre_turismo.sql
-- Baseado no documento "HLT - Banco de Dados" (destinos, pacotes, roteiros).
-- Preço base = preço total do pacote do documento (por pessoa).
-- =====================================================================
USE horizonte_livre_turismo;

INSERT INTO destinos (nome, slug, cidade, estado, descricao, destaque) VALUES
 ('Rio de Janeiro',      'rio-de-janeiro',      'Rio de Janeiro',      'RJ', 'Cartões-postais, praias e vida cultural.', 1),
 ('Gramado',             'gramado',             'Gramado',             'RS', 'Serra gaúcha, gastronomia e clima de montanha.', 1),
 ('Salvador',            'salvador',            'Salvador',            'BA', 'Centro histórico, música e culinária baiana.', 0),
 ('Foz do Iguaçu',       'foz-do-iguacu',       'Foz do Iguaçu',       'PR', 'Cataratas e natureza na tríplice fronteira.', 1),
 ('Fernando de Noronha', 'fernando-de-noronha', 'Fernando de Noronha', 'PE', 'Praias paradisíacas e mergulho.', 0),
 ('Florianópolis',       'florianopolis',       'Florianópolis',       'SC', 'Ilha com dezenas de praias e trilhas.', 0),
 ('Bonito',              'bonito',              'Bonito',              'MS', 'Rios cristalinos, grutas e ecoturismo.', 0),
 ('Manaus',              'manaus',              'Manaus',              'AM', 'Encontro das Águas e Floresta Amazônica.', 0),
 ('Porto de Galinhas',   'porto-de-galinhas',   'Ipojuca',             'PE', 'Piscinas naturais e jangadas.', 1),
 ('Campos do Jordão',    'campos-do-jordao',    'Campos do Jordão',    'SP', 'Serra da Mantiqueira, frio e charme.', 0);

INSERT INTO pacotes (titulo, slug, tipo_viagem_id, descricao, inclui, nao_inclui, duracao_dias, preco_base, vagas_por_saida, destaque) VALUES
 ('Rio de Janeiro Clássico', 'pacote-rio-de-janeiro', (SELECT id FROM tipos_viagem WHERE nome='Cidades turísticas'),
  'Cinco dias entre Pão de Açúcar, Cristo Redentor e as praias cariocas.',
  'Passagem aérea, hospedagem no Hotel Copacabana, almoço, passeios do roteiro e seguro viagem.',
  'Refeições não citadas e despesas pessoais.', 5, 2150.00, 20, 1),
 ('Gramado Serra Gaúcha', 'pacote-gramado', (SELECT id FROM tipos_viagem WHERE nome='Família'),
  'Quatro dias de passeios, parques temáticos e gastronomia na serra.',
  'Passagem aérea, hospedagem no Hotel Serra Gaúcha, almoço, passeios do roteiro e seguro viagem.',
  'Refeições não citadas e despesas pessoais.', 4, 2580.00, 20, 1),
 ('Salvador Histórica', 'pacote-salvador', (SELECT id FROM tipos_viagem WHERE nome='Destinos históricos'),
  'Seis dias pelo centro histórico, igrejas, mercados e praias de Salvador.',
  'Passagem aérea, hospedagem na Pousada Pelourinho, almoço, passeios do roteiro e seguro viagem.',
  'Refeições não citadas e despesas pessoais.', 6, 2300.00, 20, 0),
 ('Foz do Iguaçu e Cataratas', 'pacote-foz-do-iguacu', (SELECT id FROM tipos_viagem WHERE nome='Ecológicas'),
  'Três dias para conhecer as Cataratas e o Parque das Aves.',
  'Transporte de ônibus, hospedagem no Hotel Cataratas, almoço, passeios do roteiro e seguro viagem.',
  'Refeições não citadas e despesas pessoais.', 3, 1520.00, 40, 1),
 ('Fernando de Noronha', 'pacote-fernando-de-noronha', (SELECT id FROM tipos_viagem WHERE nome='Praias'),
  'Sete dias de praias, mergulho e passeio de barco em Noronha.',
  'Passagem aérea, hospedagem na Pousada Atlântica, almoço, passeios do roteiro e seguro viagem.',
  'Taxa de preservação ambiental, refeições não citadas e despesas pessoais.', 7, 5600.00, 16, 0),
 ('Florianópolis Praias', 'pacote-florianopolis', (SELECT id FROM tipos_viagem WHERE nome='Praias'),
  'Cinco dias entre Joaquina, Praia Mole, centro histórico e Lagoa da Conceição.',
  'Passagem aérea, hospedagem no Hotel Praia Azul, almoço, passeios do roteiro e seguro viagem.',
  'Refeições não citadas e despesas pessoais.', 5, 2010.00, 20, 0),
 ('Bonito Ecoturismo', 'pacote-bonito', (SELECT id FROM tipos_viagem WHERE nome='Aventura'),
  'Quatro dias de flutuação, grutas, cachoeiras e trilhas ecológicas.',
  'Transporte de ônibus, hospedagem na Pousada das Águas, almoço, passeios do roteiro e seguro viagem.',
  'Refeições não citadas e despesas pessoais.', 4, 2130.00, 30, 0),
 ('Manaus e a Floresta Amazônica', 'pacote-manaus', (SELECT id FROM tipos_viagem WHERE nome='Ecológicas'),
  'Cinco dias entre o Encontro das Águas, o Teatro Amazonas e a floresta.',
  'Passagem aérea, hospedagem no Hotel Amazônia, almoço, passeios do roteiro e seguro viagem.',
  'Refeições não citadas e despesas pessoais.', 5, 2770.00, 20, 0),
 ('Porto de Galinhas Resort', 'pacote-porto-de-galinhas', (SELECT id FROM tipos_viagem WHERE nome='Românticas'),
  'Seis dias de resort, piscinas naturais, jangada e buggy.',
  'Passagem aérea, hospedagem no Resort Porto Sol, almoço, passeios do roteiro e seguro viagem.',
  'Refeições não citadas e despesas pessoais.', 6, 3050.00, 20, 1),
 ('Campos do Jordão Romântico', 'pacote-campos-do-jordao', (SELECT id FROM tipos_viagem WHERE nome='Românticas'),
  'Três dias de Vila Capivari, jardins e teleférico na serra.',
  'Transporte de ônibus, hospedagem no Hotel Montanhas, almoço, passeios do roteiro e seguro viagem.',
  'Refeições não citadas e despesas pessoais.', 3, 1350.00, 40, 0);

-- Destino principal de cada pacote (slug do pacote = 'pacote-' + slug do destino)
INSERT INTO pacote_destinos (pacote_id, destino_id, ordem)
SELECT p.id, d.id, 1 FROM pacotes p JOIN destinos d ON CONCAT('pacote-', d.slug) = p.slug;

-- Duas saídas futuras por pacote (relativas à data da importação)
INSERT INTO saidas_pacote (pacote_id, data_saida, data_retorno, vagas_total)
SELECT p.id, DATE_ADD(CURDATE(), INTERVAL o.dias DAY),
       DATE_ADD(CURDATE(), INTERVAL (o.dias + p.duracao_dias - 1) DAY), p.vagas_por_saida
FROM pacotes p CROSS JOIN (SELECT 45 AS dias UNION ALL SELECT 90) o;

-- Roteiros (resumo dos itinerários do documento)
INSERT INTO roteiro_dias (pacote_id, dia, titulo, descricao)
SELECT p.id, v.dia, v.titulo, v.descricao FROM pacotes p JOIN (
  SELECT 'pacote-rio-de-janeiro' AS slug, 1 AS dia, 'Chegada e Pão de Açúcar' AS titulo, 'Check-in no Hotel Copacabana pela manhã e passeio pelo Pão de Açúcar à tarde.' AS descricao
  UNION ALL SELECT 'pacote-rio-de-janeiro', 2, 'Cristo Redentor', 'Visita ao Cristo Redentor, no Corcovado.'
  UNION ALL SELECT 'pacote-gramado', 1, 'Check-in e Rua Coberta', 'Check-in no Hotel Serra Gaúcha e passeio pela Rua Coberta, no centro de Gramado.'
  UNION ALL SELECT 'pacote-gramado', 2, 'Parques temáticos', 'Tour pelos parques temáticos, incluindo o Snowland.'
  UNION ALL SELECT 'pacote-salvador', 1, 'Pelourinho', 'Visita ao Pelourinho, no Centro Histórico.'
  UNION ALL SELECT 'pacote-salvador', 2, 'Elevador Lacerda', 'Passeio de Elevador Lacerda.'
  UNION ALL SELECT 'pacote-foz-do-iguacu', 1, 'Cataratas', 'Visita às Cataratas, no Parque Nacional.'
  UNION ALL SELECT 'pacote-foz-do-iguacu', 2, 'Parque das Aves', 'Passeio no Parque das Aves.'
  UNION ALL SELECT 'pacote-fernando-de-noronha', 1, 'Chegada e praias', 'Check-in na Pousada Atlântica e visita às praias do Cachorro e do Meio.'
  UNION ALL SELECT 'pacote-fernando-de-noronha', 2, 'Mergulho', 'Mergulho com cilindro na Baía do Sancho.'
  UNION ALL SELECT 'pacote-fernando-de-noronha', 3, 'Passeio de barco', 'Passeio de barco ao redor da ilha.'
  UNION ALL SELECT 'pacote-florianopolis', 1, 'Praia da Joaquina', 'Check-in no Hotel Praia Azul e tarde na Praia da Joaquina.'
  UNION ALL SELECT 'pacote-florianopolis', 2, 'Centro histórico', 'Centro histórico e Mercado Público.'
  UNION ALL SELECT 'pacote-florianopolis', 3, 'Praia Mole e trilhas', 'Praia Mole e trilhas na região da Lagoa da Conceição.'
  UNION ALL SELECT 'pacote-bonito', 1, 'Rio Sucuri', 'Check-in na Pousada das Águas e flutuação no Rio Sucuri.'
  UNION ALL SELECT 'pacote-bonito', 2, 'Gruta do Lago Azul', 'Visita à Gruta do Lago Azul.'
  UNION ALL SELECT 'pacote-bonito', 3, 'Cachoeiras e trilhas', 'Cachoeiras e trilhas ecológicas no parque ecológico.'
  UNION ALL SELECT 'pacote-manaus', 1, 'Encontro das Águas', 'Check-in no Hotel Amazônia e visita ao Encontro das Águas (Rio Negro e Solimões).'
  UNION ALL SELECT 'pacote-manaus', 2, 'Teatro Amazonas', 'Tour pelo Teatro Amazonas, no centro de Manaus.'
  UNION ALL SELECT 'pacote-manaus', 3, 'Floresta Amazônica', 'Passeio na Floresta Amazônica, em reserva florestal.'
  UNION ALL SELECT 'pacote-porto-de-galinhas', 1, 'Resort e piscinas naturais', 'Check-in no Resort Porto Sol e visita às piscinas naturais.'
  UNION ALL SELECT 'pacote-porto-de-galinhas', 2, 'Jangada', 'Passeio de jangada na praia principal.'
  UNION ALL SELECT 'pacote-porto-de-galinhas', 3, 'Buggy', 'Buggy pelas praias do litoral sul.'
  UNION ALL SELECT 'pacote-campos-do-jordao', 1, 'Vila Capivari', 'Check-in no Hotel Montanhas e passeio pela Vila Capivari.'
  UNION ALL SELECT 'pacote-campos-do-jordao', 2, 'Parque Amantikir', 'Visita aos jardins do Parque Amantikir.'
  UNION ALL SELECT 'pacote-campos-do-jordao', 3, 'Teleférico', 'Teleférico e Morro do Elefante.'
) v ON v.slug = p.slug;
