--
-- PostgreSQL database dump
--

\restrict acJ20m8ZUjSFCSEBzKCW1dh6dbauhcMPHYAsSQ37QfVAwoArNbkP0ar9dWg9Od0

-- Dumped from database version 17.6
-- Dumped by pg_dump version 17.6

-- Started on 2026-12-14 14:36:12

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
-- TOC entry 220 (class 1259 OID 25101)
-- Name: admin; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.admin (
    id integer NOT NULL,
    username character varying(50) NOT NULL,
    password character varying(255) NOT NULL
);


ALTER TABLE public.admin OWNER TO postgres;

--
-- TOC entry 219 (class 1259 OID 25100)
-- Name: admin_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.admin_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.admin_id_seq OWNER TO postgres;

--
-- TOC entry 4843 (class 0 OID 0)
-- Dependencies: 219
-- Name: admin_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.admin_id_seq OWNED BY public.admin.id;


--
-- TOC entry 224 (class 1259 OID 25119)
-- Name: detail_pesanan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detail_pesanan (
    id integer NOT NULL,
    pesanan_id integer,
    menu_id integer,
    qty integer NOT NULL,
    subtotal numeric(10,2)
);


ALTER TABLE public.detail_pesanan OWNER TO postgres;

--
-- TOC entry 223 (class 1259 OID 25118)
-- Name: detail_pesanan_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.detail_pesanan_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.detail_pesanan_id_seq OWNER TO postgres;

--
-- TOC entry 4844 (class 0 OID 0)
-- Dependencies: 223
-- Name: detail_pesanan_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.detail_pesanan_id_seq OWNED BY public.detail_pesanan.id;


--
-- TOC entry 218 (class 1259 OID 25092)
-- Name: menu; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.menu (
    id integer NOT NULL,
    nama character varying(100) NOT NULL,
    deskripsi text,
    harga numeric(10,2) NOT NULL,
    foto character varying(255),
    kategori character varying(50)
);


ALTER TABLE public.menu OWNER TO postgres;

--
-- TOC entry 217 (class 1259 OID 25091)
-- Name: menu_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.menu_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.menu_id_seq OWNER TO postgres;

--
-- TOC entry 4845 (class 0 OID 0)
-- Dependencies: 217
-- Name: menu_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.menu_id_seq OWNED BY public.menu.id;


--
-- TOC entry 222 (class 1259 OID 25110)
-- Name: pesanan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pesanan (
    id integer NOT NULL,
    nama_pelanggan character varying(100) NOT NULL,
    no_hp character varying(20),
    total numeric(10,2),
    status character varying(50) DEFAULT 'pending'::character varying,
    tanggal timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.pesanan OWNER TO postgres;

--
-- TOC entry 221 (class 1259 OID 25109)
-- Name: pesanan_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pesanan_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pesanan_id_seq OWNER TO postgres;

--
-- TOC entry 4846 (class 0 OID 0)
-- Dependencies: 221
-- Name: pesanan_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pesanan_id_seq OWNED BY public.pesanan.id;


--
-- TOC entry 226 (class 1259 OID 25136)
-- Name: sedekah_jumat; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.sedekah_jumat (
    id integer NOT NULL,
    nama character varying(100),
    nominal numeric(10,2),
    tanggal timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.sedekah_jumat OWNER TO postgres;

--
-- TOC entry 225 (class 1259 OID 25135)
-- Name: sedekah_jumat_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.sedekah_jumat_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.sedekah_jumat_id_seq OWNER TO postgres;

--
-- TOC entry 4847 (class 0 OID 0)
-- Dependencies: 225
-- Name: sedekah_jumat_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.sedekah_jumat_id_seq OWNED BY public.sedekah_jumat.id;


--
-- TOC entry 4662 (class 2604 OID 25104)
-- Name: admin id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.admin ALTER COLUMN id SET DEFAULT nextval('public.admin_id_seq'::regclass);


--
-- TOC entry 4666 (class 2604 OID 25122)
-- Name: detail_pesanan id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pesanan ALTER COLUMN id SET DEFAULT nextval('public.detail_pesanan_id_seq'::regclass);


--
-- TOC entry 4661 (class 2604 OID 25095)
-- Name: menu id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.menu ALTER COLUMN id SET DEFAULT nextval('public.menu_id_seq'::regclass);


--
-- TOC entry 4663 (class 2604 OID 25113)
-- Name: pesanan id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pesanan ALTER COLUMN id SET DEFAULT nextval('public.pesanan_id_seq'::regclass);


--
-- TOC entry 4667 (class 2604 OID 25139)
-- Name: sedekah_jumat id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sedekah_jumat ALTER COLUMN id SET DEFAULT nextval('public.sedekah_jumat_id_seq'::regclass);


--
-- TOC entry 4831 (class 0 OID 25101)
-- Dependencies: 220
-- Data for Name: admin; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.admin (id, username, password) FROM stdin;
\.


--
-- TOC entry 4835 (class 0 OID 25119)
-- Dependencies: 224
-- Data for Name: detail_pesanan; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.detail_pesanan (id, pesanan_id, menu_id, qty, subtotal) FROM stdin;
\.


--
-- TOC entry 4829 (class 0 OID 25092)
-- Dependencies: 218
-- Data for Name: menu; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.menu (id, nama, deskripsi, harga, foto, kategori) FROM stdin;
\.


--
-- TOC entry 4833 (class 0 OID 25110)
-- Dependencies: 222
-- Data for Name: pesanan; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pesanan (id, nama_pelanggan, no_hp, total, status, tanggal) FROM stdin;
\.


--
-- TOC entry 4837 (class 0 OID 25136)
-- Dependencies: 226
-- Data for Name: sedekah_jumat; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sedekah_jumat (id, nama, nominal, tanggal) FROM stdin;
\.


--
-- TOC entry 4848 (class 0 OID 0)
-- Dependencies: 219
-- Name: admin_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.admin_id_seq', 1, false);


--
-- TOC entry 4849 (class 0 OID 0)
-- Dependencies: 223
-- Name: detail_pesanan_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.detail_pesanan_id_seq', 1, false);


--
-- TOC entry 4850 (class 0 OID 0)
-- Dependencies: 217
-- Name: menu_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.menu_id_seq', 1, false);


--
-- TOC entry 4851 (class 0 OID 0)
-- Dependencies: 221
-- Name: pesanan_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.pesanan_id_seq', 1, false);


--
-- TOC entry 4852 (class 0 OID 0)
-- Dependencies: 225
-- Name: sedekah_jumat_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.sedekah_jumat_id_seq', 1, false);


--
-- TOC entry 4672 (class 2606 OID 25106)
-- Name: admin admin_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.admin
    ADD CONSTRAINT admin_pkey PRIMARY KEY (id);


--
-- TOC entry 4674 (class 2606 OID 25108)
-- Name: admin admin_username_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.admin
    ADD CONSTRAINT admin_username_key UNIQUE (username);


--
-- TOC entry 4678 (class 2606 OID 25124)
-- Name: detail_pesanan detail_pesanan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT detail_pesanan_pkey PRIMARY KEY (id);


--
-- TOC entry 4670 (class 2606 OID 25099)
-- Name: menu menu_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.menu
    ADD CONSTRAINT menu_pkey PRIMARY KEY (id);


--
-- TOC entry 4676 (class 2606 OID 25117)
-- Name: pesanan pesanan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pesanan
    ADD CONSTRAINT pesanan_pkey PRIMARY KEY (id);


--
-- TOC entry 4680 (class 2606 OID 25142)
-- Name: sedekah_jumat sedekah_jumat_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sedekah_jumat
    ADD CONSTRAINT sedekah_jumat_pkey PRIMARY KEY (id);


--
-- TOC entry 4681 (class 2606 OID 25130)
-- Name: detail_pesanan detail_pesanan_menu_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT detail_pesanan_menu_id_fkey FOREIGN KEY (menu_id) REFERENCES public.menu(id);


--
-- TOC entry 4682 (class 2606 OID 25125)
-- Name: detail_pesanan detail_pesanan_pesanan_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT detail_pesanan_pesanan_id_fkey FOREIGN KEY (pesanan_id) REFERENCES public.pesanan(id) ON DELETE CASCADE;


-- Completed on 2026-12-14 14:36:12

--
-- PostgreSQL database dump complete
--

\unrestrict acJ20m8ZUjSFCSEBzKCW1dh6dbauhcMPHYAsSQ37QfVAwoArNbkP0ar9dWg9Od0

