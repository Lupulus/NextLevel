--
-- PostgreSQL database dump
--

\restrict Hmn1Vu6hVeHlSdO3OvPCzNar7j3DDwwt3HegJXUfuAbnKpLIQ8D3CHDRVWSf7kb

-- Dumped from database version 17.6
-- Dumped by pg_dump version 17.6

-- Started on 2025-09-25 14:02:26

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 218 (class 1259 OID 16463)
-- Name: utilisateurs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.utilisateurs (
    id integer NOT NULL,
    pseudo character varying(100),
    prenom character varying(100),
    nom character varying(100),
    email character varying(150),
    mot_de_passe text,
    date_inscription timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    role character varying(50) DEFAULT 'membre'::character varying
);


ALTER TABLE public.utilisateurs OWNER TO postgres;

--
-- TOC entry 217 (class 1259 OID 16462)
-- Name: utilisateurs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.utilisateurs_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.utilisateurs_id_seq OWNER TO postgres;

--
-- TOC entry 4901 (class 0 OID 0)
-- Dependencies: 217
-- Name: utilisateurs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.utilisateurs_id_seq OWNED BY public.utilisateurs.id;


--
-- TOC entry 4742 (class 2604 OID 16466)
-- Name: utilisateurs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.utilisateurs ALTER COLUMN id SET DEFAULT nextval('public.utilisateurs_id_seq'::regclass);


--
-- TOC entry 4895 (class 0 OID 16463)
-- Dependencies: 218
-- Data for Name: utilisateurs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.utilisateurs (id, pseudo, prenom, nom, email, mot_de_passe, date_inscription, role) FROM stdin;
1	dezpeo	,sekgn	oldpzk	admin@gmail.com	$2y$10$hZGT/jmwCh1tx7KPUUc62u4XqP1X.ypgZ4YuxS/eo/ty7FdZYXGLC	2025-09-22 15:45:41.18309	membre
2	pesueklk	dnfkldn	eoppo	valeene@gmail.com	$2y$10$TM2Nw1T3zZLQPFa9O5Q0aOOCbNupOZSiLBV73rQkpwo1kx65QchE.	2025-09-22 16:00:59.207386	membre
3	pseudo_test	prenom_test	nom_test	test1@gmail.com	$2y$10$TM2Nw1T3zZLQPFa9O5Q0aOOCbNupOZSiLBV73rQkpwo1kx65QchE.	2025-09-22 16:07:44.322669	admin
\.


--
-- TOC entry 4902 (class 0 OID 0)
-- Dependencies: 217
-- Name: utilisateurs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.utilisateurs_id_seq', 3, true);


--
-- TOC entry 4746 (class 2606 OID 16473)
-- Name: utilisateurs utilisateurs_email_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.utilisateurs
    ADD CONSTRAINT utilisateurs_email_key UNIQUE (email);


--
-- TOC entry 4748 (class 2606 OID 16471)
-- Name: utilisateurs utilisateurs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.utilisateurs
    ADD CONSTRAINT utilisateurs_pkey PRIMARY KEY (id);


-- Completed on 2025-09-25 14:02:27

--
-- PostgreSQL database dump complete
--

\unrestrict Hmn1Vu6hVeHlSdO3OvPCzNar7j3DDwwt3HegJXUfuAbnKpLIQ8D3CHDRVWSf7kb

