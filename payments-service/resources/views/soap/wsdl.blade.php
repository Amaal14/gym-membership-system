{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<definitions name="PaymentsService"
             targetNamespace="http://gym.local/payments"
             xmlns="http://schemas.xmlsoap.org/wsdl/"
             xmlns:soap="http://schemas.xmlsoap.org/wsdl/soap/"
             xmlns:gym="http://gym.local/payments"
             xmlns:xsd="http://www.w3.org/2001/XMLSchema">

    <message name="GetMemberBalanceRequest">
        <part name="memberId" type="xsd:int"/>
    </message>
    <message name="GetMemberBalanceResponse">
        <part name="memberId" type="xsd:int"/>
        <part name="totalPaid" type="xsd:decimal"/>
        <part name="totalPending" type="xsd:decimal"/>
        <part name="paymentsCount" type="xsd:int"/>
        <part name="lastPaymentDate" type="xsd:string"/>
    </message>

    <portType name="PaymentsPortType">
        <operation name="GetMemberBalance">
            <input message="gym:GetMemberBalanceRequest"/>
            <output message="gym:GetMemberBalanceResponse"/>
        </operation>
    </portType>

    <binding name="PaymentsBinding" type="gym:PaymentsPortType">
        <soap:binding style="rpc" transport="http://schemas.xmlsoap.org/soap/http"/>
        <operation name="GetMemberBalance">
            <soap:operation soapAction="GetMemberBalance"/>
            <input><soap:body use="literal" namespace="http://gym.local/payments"/></input>
            <output><soap:body use="literal" namespace="http://gym.local/payments"/></output>
        </operation>
    </binding>

    <service name="PaymentsService">
        <port name="PaymentsPort" binding="gym:PaymentsBinding">
            <soap:address location="{{ $url }}"/>
        </port>
    </service>
</definitions>
